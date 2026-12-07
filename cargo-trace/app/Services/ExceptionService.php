<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ExceptionService
{
    /**
     * Melaporkan gangguan/exception pada shipment dan memperbarui ETA bila perlu.
     */
    public function reportException(Shipment $shipment, array $data, User $operator): ShipmentException
    {
        if ($shipment->status === 'DELIVERED') {
            throw new InvalidArgumentException('Shipment yang sudah DELIVERED tidak dapat ditambahkan laporan exception.');
        }

        return DB::transaction(function () use ($shipment, $data, $operator) {
            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'description' => $data['description'],
                'severity' => $data['severity'],
                'status' => 'OPEN',
                'reported_at' => now(),
                'handled_by' => $operator->id,
            ]);

            $etaNote = '';
            if (!empty($data['new_estimated_arrival'])) {
                $oldEta = $shipment->estimated_arrival;
                $shipment->update([
                    'estimated_arrival' => $data['new_estimated_arrival'],
                ]);
                $etaNote = ' Estimasi tiba (ETA) diperbarui menjadi ' . $shipment->estimated_arrival->format('d M Y H:i') . '.';

                AuditLog::create([
                    'user_id' => $operator->id,
                    'action' => 'UPDATE_SHIPMENT_ETA',
                    'table_name' => 'shipments',
                    'record_id' => $shipment->id,
                    'old_values' => ['estimated_arrival' => $oldEta],
                    'new_values' => ['estimated_arrival' => $shipment->estimated_arrival],
                    'ip_address' => request()->ip(),
                ]);
            }

            // Catat di timeline tracking bahwa terjadi gangguan tanpa mengubah status lifecycle utama
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $data['location_id'] ?? null,
                'event_type' => 'EXCEPTION_' . $data['severity'],
                'description' => "[{$data['exception_type']}] {$data['description']}{$etaNote}",
                'event_time' => now(),
                'created_by' => $operator->id,
            ]);

            // Kirim notifikasi ke customer
            $customerUserId = $shipment->shipmentRequest?->customer?->user_id;
            if ($customerUserId) {
                Notification::create([
                    'user_id' => $customerUserId,
                    'shipment_id' => $shipment->id,
                    'title' => "Peringatan Gangguan Pengiriman ({$data['severity']})",
                    'message' => "Shipment {$shipment->shipment_number} mengalami kendala {$data['exception_type']}: {$data['description']}{$etaNote}",
                    'notification_type' => 'SHIPMENT_EXCEPTION',
                ]);
            }

            AuditLog::create([
                'user_id' => $operator->id,
                'action' => 'REPORT_SHIPMENT_EXCEPTION',
                'table_name' => 'shipment_exceptions',
                'record_id' => $exception->id,
                'new_values' => $exception->toArray(),
                'ip_address' => request()->ip(),
            ]);

            return $exception;
        });
    }

    /**
     * Menyelesaikan atau mengeskalasi exception yang sedang aktif.
     */
    public function updateExceptionStatus(ShipmentException $exception, string $status, string $resolutionNotes, User $operator): ShipmentException
    {
        if (!in_array($status, ['IN_PROGRESS', 'RESOLVED', 'ESCALATED'], true)) {
            throw new InvalidArgumentException('Status penanganan exception tidak valid.');
        }

        return DB::transaction(function () use ($exception, $status, $resolutionNotes, $operator) {
            $oldStatus = $exception->status;

            $exception->update([
                'status' => $status,
                'handled_by' => $operator->id,
                'resolution_notes' => $resolutionNotes,
                'resolved_at' => $status === 'RESOLVED' ? now() : $exception->resolved_at,
            ]);

            if ($status === 'RESOLVED') {
                $shipment = $exception->shipment;

                TrackingEvent::create([
                    'shipment_id' => $shipment->id,
                    'event_type' => 'EXCEPTION_RESOLVED',
                    'description' => "Kendala [{$exception->exception_type}] telah diselesaikan: {$resolutionNotes}",
                    'event_time' => now(),
                    'created_by' => $operator->id,
                ]);

                $customerUserId = $shipment->shipmentRequest?->customer?->user_id;
                if ($customerUserId) {
                    Notification::create([
                        'user_id' => $customerUserId,
                        'shipment_id' => $shipment->id,
                        'title' => 'Kendala Pengiriman Telah Diselesaikan',
                        'message' => "Kendala {$exception->exception_type} pada shipment {$shipment->shipment_number} telah ditangani: {$resolutionNotes}",
                        'notification_type' => 'EXCEPTION_RESOLVED',
                    ]);
                }
            }

            AuditLog::create([
                'user_id' => $operator->id,
                'action' => 'UPDATE_EXCEPTION_STATUS',
                'table_name' => 'shipment_exceptions',
                'record_id' => $exception->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => $status, 'resolution_notes' => $resolutionNotes],
                'ip_address' => request()->ip(),
            ]);

            return $exception;
        });
    }
}
