<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentRequest;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ShipmentService
{
    /**
     * Membuat permintaan pengiriman baru (Online oleh Customer atau Walk-in oleh Operator).
     */
    public function createRequest(array $data, array $items, User $actor): ShipmentRequest
    {
        return DB::transaction(function () use ($data, $items, $actor) {
            $shipmentRequest = ShipmentRequest::create([
                'customer_id' => $data['customer_id'],
                'created_by' => $actor->id,
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'receiver_name' => $data['receiver_name'],
                'receiver_phone' => $data['receiver_phone'],
                'receiver_address' => $data['receiver_address'],
                'receiver_country' => $data['receiver_country'],
                'request_channel' => $actor->isCustomer() ? 'online' : 'walk_in',
                'status' => 'PENDING',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $shipmentRequest->items()->create([
                    'item_name' => $item['item_name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'weight' => $item['weight'],
                    'volume' => $item['volume'] ?? null,
                ]);
            }

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'CREATE_SHIPMENT_REQUEST',
                'table_name' => 'shipment_requests',
                'record_id' => $shipmentRequest->id,
                'new_values' => $shipmentRequest->toArray(),
                'ip_address' => request()->ip(),
            ]);

            return $shipmentRequest;
        });
    }

    /**
     * Operator mengembalikan permintaan untuk revisi atau menolak permintaan.
     */
    public function reviewRequest(ShipmentRequest $shipmentRequest, string $status, ?string $notes, User $operator): ShipmentRequest
    {
        if (!in_array($status, ['NEEDS_REVISION', 'REJECTED'], true)) {
            throw new InvalidArgumentException('Status review tidak valid.');
        }

        if ($shipmentRequest->status === 'APPROVED') {
            throw new InvalidArgumentException('Permintaan yang sudah disetujui tidak dapat diubah statusnya.');
        }

        return DB::transaction(function () use ($shipmentRequest, $status, $notes, $operator) {
            $oldValues = $shipmentRequest->only(['status', 'notes']);

            $shipmentRequest->update([
                'status' => $status,
                'notes' => $notes,
                'reviewed_by' => $operator->id,
                'reviewed_at' => now(),
            ]);

            if ($shipmentRequest->customer && $shipmentRequest->customer->user_id) {
                Notification::create([
                    'user_id' => $shipmentRequest->customer->user_id,
                    'title' => $status === 'NEEDS_REVISION' ? 'Permintaan Pengiriman Perlu Revisi' : 'Permintaan Pengiriman Ditolak',
                    'message' => "Permintaan pengiriman #{$shipmentRequest->id} berstatus {$status}. Catatan: " . ($notes ?: '-'),
                    'notification_type' => 'REQUEST_REVIEWED',
                ]);
            }

            AuditLog::create([
                'user_id' => $operator->id,
                'action' => "REQUEST_{$status}",
                'table_name' => 'shipment_requests',
                'record_id' => $shipmentRequest->id,
                'old_values' => $oldValues,
                'new_values' => $shipmentRequest->only(['status', 'notes', 'reviewed_by']),
                'ip_address' => request()->ip(),
            ]);

            return $shipmentRequest;
        });
    }

    /**
     * Operator menyetujui permintaan -> otomatis membuat Shipment resmi, menyalin item, dan membuat tracking awal.
     */
    public function approveRequest(ShipmentRequest $shipmentRequest, array $scheduleData, User $operator): Shipment
    {
        if ($shipmentRequest->status === 'APPROVED' || $shipmentRequest->shipment()->exists()) {
            throw new InvalidArgumentException('Permintaan ini sudah pernah disetujui sebelumnya.');
        }

        return DB::transaction(function () use ($shipmentRequest, $scheduleData, $operator) {
            $shipmentRequest->update([
                'status' => 'APPROVED',
                'notes' => $scheduleData['notes'] ?? $shipmentRequest->notes,
                'reviewed_by' => $operator->id,
                'reviewed_at' => now(),
            ]);

            // Generate nomor shipment unik: CT-YYYYMMDD-XXXXXX
            $shipmentNumber = 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            $shipment = Shipment::create([
                'request_id' => $shipmentRequest->id,
                'shipment_number' => $shipmentNumber,
                'voyage_id' => $scheduleData['voyage_id'] ?? null,
                'origin_id' => $shipmentRequest->origin_id,
                'destination_id' => $shipmentRequest->destination_id,
                'receiver_name' => $shipmentRequest->receiver_name,
                'receiver_phone' => $shipmentRequest->receiver_phone,
                'receiver_address' => $shipmentRequest->receiver_address,
                'receiver_country' => $shipmentRequest->receiver_country,
                'expected_departure' => $scheduleData['expected_departure'],
                'expected_arrival' => $scheduleData['expected_arrival'],
                'estimated_arrival' => $scheduleData['expected_arrival'],
                'status' => !empty($scheduleData['voyage_id']) ? 'BOOKED' : 'CREATED',
            ]);

            // Salin seluruh request_items menjadi snapshot shipment_items
            foreach ($shipmentRequest->items as $reqItem) {
                ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'item_name' => $reqItem->item_name,
                    'description' => $reqItem->description,
                    'quantity' => $reqItem->quantity,
                    'weight' => $reqItem->weight,
                    'volume' => $reqItem->volume,
                ]);
            }

            // Catat Tracking Event pertama
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $shipment->origin_id,
                'event_type' => $shipment->status,
                'description' => 'Shipment resmi dibuat dari permintaan #' . $shipmentRequest->id . '.',
                'event_time' => now(),
                'created_by' => $operator->id,
            ]);

            // Kirim notifikasi ke customer jika memiliki akun
            if ($shipmentRequest->customer && $shipmentRequest->customer->user_id) {
                Notification::create([
                    'user_id' => $shipmentRequest->customer->user_id,
                    'shipment_id' => $shipment->id,
                    'title' => 'Permintaan Pengiriman Disetujui',
                    'message' => "Permintaan Anda telah disetujui dengan Nomor Tracking: {$shipment->shipment_number}.",
                    'notification_type' => 'SHIPMENT_CREATED',
                ]);
            }

            AuditLog::create([
                'user_id' => $operator->id,
                'action' => 'APPROVE_REQUEST_CREATE_SHIPMENT',
                'table_name' => 'shipments',
                'record_id' => $shipment->id,
                'new_values' => $shipment->toArray(),
                'ip_address' => request()->ip(),
            ]);

            return $shipment;
        });
    }
}
