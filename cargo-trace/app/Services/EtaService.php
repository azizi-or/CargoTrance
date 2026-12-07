<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    public function evaluate(Shipment $shipment): array
    {
        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = Carbon::parse($shipment->estimated_arrival ?? $shipment->expected_arrival);

        if ($shipment->status === 'DELIVERED') {
            $deliveredEvent = $shipment->trackingEvents
                ->where('event_type', 'DELIVERED')
                ->sortByDesc('event_time')
                ->first();

            if ($deliveredEvent) {
                $estimated = Carbon::parse($deliveredEvent->event_time);
            }
        } elseif (now()->greaterThan($estimated)) {
            // Jika belum DELIVERED namun waktu sekarang sudah melewati estimated_arrival
            $estimated = now();
        }

        $delayMinutes = (int) $expected->diffInMinutes($estimated, false);
        $isDelayed = $delayMinutes > 0;

        return [
            'status' => $isDelayed ? 'DELAYED' : 'ON_TIME',
            'is_delayed' => $isDelayed,
            'delay_minutes' => max(0, $delayMinutes),
            'delay_hours' => $isDelayed ? round($delayMinutes / 60, 1) : 0,
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ];
    }
}
