<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\VesselPosition;
use App\Models\Voyage;
use App\Services\EtaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingApiController extends Controller
{
    public function __construct(protected EtaService $etaService)
    {
    }

    /**
     * GET /api/shipments/{shipmentNumber}/tracking
     * Mengembalikan status, timeline, rute pelabuhan, dan koordinat kapal terkini secara real-time.
     */
    public function showShipment(string $shipmentNumber): JsonResponse
    {
        $shipment = Shipment::with([
            'origin',
            'destination',
            'voyage.vessel.carrier',
            'voyage.stops.location',
            'voyage.vesselPositions',
            'trackingEvents.location',
            'exceptions',
        ])->where('shipment_number', strtoupper($shipmentNumber))->first();

        if (!$shipment) {
            return response()->json([
                'message' => 'Nomor shipment tidak ditemukan.',
            ], 404);
        }

        $etaInfo = $this->etaService->evaluate($shipment);

        $positions = $shipment->voyage
            ? $shipment->voyage->vesselPositions->sortBy('recorded_at')->values()
            : collect();

        $latestPosition = $positions->last();

        return response()->json([
            'shipment_number' => $shipment->shipment_number,
            'status' => $shipment->status,
            'eta_status' => $etaInfo['status'],
            'delay_hours' => $etaInfo['delay_hours'],
            'expected_arrival' => $etaInfo['expected_arrival']->toIso8601String(),
            'estimated_arrival' => $etaInfo['estimated_arrival']->toIso8601String(),
            'origin' => [
                'name' => $shipment->origin->location_name,
                'port_code' => $shipment->origin->port_code,
                'lat' => (float) $shipment->origin->latitude,
                'lng' => (float) $shipment->origin->longitude,
            ],
            'destination' => [
                'name' => $shipment->destination->location_name,
                'port_code' => $shipment->destination->port_code,
                'lat' => (float) $shipment->destination->latitude,
                'lng' => (float) $shipment->destination->longitude,
            ],
            'voyage' => $shipment->voyage ? [
                'id' => $shipment->voyage->id,
                'voyage_number' => $shipment->voyage->voyage_number,
                'status' => $shipment->voyage->status,
                'vessel_name' => $shipment->voyage->vessel->vessel_name,
                'carrier_name' => $shipment->voyage->vessel->carrier->carrier_name,
                'stops' => $shipment->voyage->stops->map(fn ($stop) => [
                    'order' => $stop->stop_order,
                    'name' => $stop->location->location_name,
                    'port_code' => $stop->location->port_code,
                    'lat' => (float) $stop->location->latitude,
                    'lng' => (float) $stop->location->longitude,
                ]),
                'latest_position' => $latestPosition ? [
                    'lat' => (float) $latestPosition->latitude,
                    'lng' => (float) $latestPosition->longitude,
                    'recorded_at' => $latestPosition->recorded_at->format('d M Y H:i:s'),
                ] : null,
                'trail' => $positions->map(fn ($p) => [
                    (float) $p->latitude,
                    (float) $p->longitude,
                ]),
            ] : null,
            'events' => $shipment->trackingEvents->map(fn ($ev) => [
                'event_type' => $ev->event_type,
                'description' => $ev->description,
                'location' => $ev->location?->location_name,
                'event_time' => $ev->event_time->format('d M Y H:i'),
            ]),
        ]);
    }

    /**
     * GET /api/voyages/{voyage}/positions
     * Mengambil koordinat kapal terkini untuk halaman detail voyage.
     */
    public function voyagePositions(Voyage $voyage): JsonResponse
    {
        $voyage->load(['origin', 'destination', 'stops.location', 'vesselPositions', 'vessel']);
        $positions = $voyage->vesselPositions->sortBy('recorded_at')->values();
        $latest = $positions->last();

        return response()->json([
            'voyage_number' => $voyage->voyage_number,
            'vessel_name' => $voyage->vessel->vessel_name,
            'status' => $voyage->status,
            'latest_position' => $latest ? [
                'lat' => (float) $latest->latitude,
                'lng' => (float) $latest->longitude,
                'recorded_at' => $latest->recorded_at->format('d M Y H:i:s'),
            ] : null,
            'trail' => $positions->map(fn ($p) => [(float) $p->latitude, (float) $p->longitude]),
        ]);
    }

    /**
     * POST /api/voyages/{voyage}/simulate-step
     * Menggerakkan posisi kapal maju 15% menuju pelabuhan tujuan (untuk demonstrasi live GPS tracking).
     */
    public function simulateStep(Voyage $voyage): JsonResponse
    {
        $voyage->load(['origin', 'destination', 'vesselPositions']);

        $lastPos = $voyage->vesselPositions->sortBy('recorded_at')->last();
        $currentLat = $lastPos ? (float) $lastPos->latitude : (float) $voyage->origin->latitude;
        $currentLng = $lastPos ? (float) $lastPos->longitude : (float) $voyage->origin->longitude;

        $destLat = (float) $voyage->destination->latitude;
        $destLng = (float) $voyage->destination->longitude;

        // Geser 15% sisa jarak menuju pelabuhan tujuan + sedikit variasi alami jalur laut
        $nextLat = $currentLat + ($destLat - $currentLat) * 0.15;
        $nextLng = $currentLng + ($destLng - $currentLng) * 0.15;

        // Jika sudah sangat dekat (< 0.05 derajat), tempelkan tepat ke koordinat tujuan
        if (abs($destLat - $nextLat) < 0.05 && abs($destLng - $nextLng) < 0.05) {
            $nextLat = $destLat;
            $nextLng = $destLng;
        }

        $newPos = VesselPosition::create([
            'voyage_id' => $voyage->id,
            'latitude' => round($nextLat, 7),
            'longitude' => round($nextLng, 7),
            'recorded_at' => now(),
        ]);

        if ($voyage->status === 'SCHEDULED') {
            $voyage->update(['status' => 'IN_PROGRESS']);
        }

        return response()->json([
            'message' => 'Posisi kapal berhasil diperbarui.',
            'position' => [
                'lat' => (float) $newPos->latitude,
                'lng' => (float) $newPos->longitude,
                'recorded_at' => $newPos->recorded_at->format('d M Y H:i:s'),
            ],
        ]);
    }
}
