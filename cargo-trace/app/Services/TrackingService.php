<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TrackingService
{
    /**
     * Peta transisi status shipment yang diizinkan secara berurutan.
     */
    private const ALLOWED_TRANSITIONS = [
        'CREATED' => ['BOOKED'],
        'BOOKED' => ['PICKED_UP'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED' => [], // Terminal status
    ];

    /**
     * Memeriksa apakah transisi status shipment valid.
     */
    public function canTransition(string $currentStatus, string $nextStatus): bool
    {
        if ($currentStatus === $nextStatus) {
            return true; // Menambahkan catatan tracking pada status aktif saat ini diperbolehkan
        }

        return in_array($nextStatus, self::ALLOWED_TRANSITIONS[$currentStatus] ?? [], true);
    }

    /**
     * Menetapkan voyage ke shipment.
     */
    public function assignVoyage(Shipment $shipment, int $voyageId, User $operator): Shipment
    {
        if (in_array($shipment->status, ['IN_TRANSIT', 'DELIVERED'], true)) {
            throw new InvalidArgumentException('Voyage tidak dapat diubah karena shipment sudah dalam perjalanan atau selesai.');
        }

        $voyage = Voyage::findOrFail($voyageId);

        return DB::transaction(function () use ($shipment, $voyage, $operator) {
            $oldValues = $shipment->only(['voyage_id', 'status']);
            $newStatus = $shipment->status === 'CREATED' ? 'BOOKED' : $shipment->status;

            $shipment->update([
                'voyage_id' => $voyage->id,
                'status' => $newStatus,
            ]);

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $voyage->origin_id,
                'event_type' => $newStatus,
                'description' => "Shipment dijadwalkan pada Voyage {$voyage->voyage_number} ({$voyage->vessel->vessel_name}).",
                'event_time' => now(),
                'created_by' => $operator->id,
            ]);

            AuditLog::create([
                'user_id' => $operator->id,
                'action' => 'ASSIGN_VOYAGE',
                'table_name' => 'shipments',
                'record_id' => $shipment->id,
                'old_values' => $oldValues,
                'new_values' => $shipment->only(['voyage_id', 'status']),
                'ip_address' => request()->ip(),
            ]);

            return $shipment;
        });
    }

    /**
     * Menambahkan tracking event baru dan memvalidasi perubahan status shipment.
     */
    public function addTrackingEvent(Shipment $shipment, array $data, User $operator): TrackingEvent
    {
        $targetStatus = $data['status'];

        if (!$this->canTransition($shipment->status, $targetStatus)) {
            throw new InvalidArgumentException(
                "Transisi status tidak valid dari {$shipment->status} ke {$targetStatus}. Urutan wajib: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED."
            );
        }

        if ($targetStatus === 'BOOKED' && empty($shipment->voyage_id)) {
            throw new InvalidArgumentException('Tentukan jadwal Voyage terlebih dahulu sebelum mengubah status menjadi BOOKED.');
        }

        return DB::transaction(function () use ($shipment, $data, $targetStatus, $operator) {
            $oldStatus = $shipment->status;

            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $data['location_id'] ?? null,
                'event_type' => $targetStatus,
                'description' => $data['description'],
                'event_time' => $data['event_time'],
                'created_by' => $operator->id,
            ]);

            if ($oldStatus !== $targetStatus) {
                $shipment->update(['status' => $targetStatus]);

                // Kirim notifikasi ke customer saat status berubah
                $customerUserId = $shipment->shipmentRequest?->customer?->user_id;
                if ($customerUserId) {
                    Notification::create([
                        'user_id' => $customerUserId,
                        'shipment_id' => $shipment->id,
                        'title' => "Status Shipment Diperbarui: {$targetStatus}",
                        'message' => "Shipment {$shipment->shipment_number} kini berstatus {$targetStatus}. {$data['description']}",
                        'notification_type' => 'TRACKING_UPDATE',
                    ]);
                }

                AuditLog::create([
                    'user_id' => $operator->id,
                    'action' => 'UPDATE_SHIPMENT_STATUS',
                    'table_name' => 'shipments',
                    'record_id' => $shipment->id,
                    'old_values' => ['status' => $oldStatus],
                    'new_values' => ['status' => $targetStatus],
                    'ip_address' => request()->ip(),
                ]);
            }

            return $event;
        });
    }
}
