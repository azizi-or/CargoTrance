<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\Vessel;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function __construct(protected EtaService $etaService)
    {
    }

    public function index(Request $request): View
    {
        $shipment = null;
        $etaInfo = null;
        $notFound = false;

        if ($request->filled('shipment_number')) {
            $number = strtoupper(trim($request->shipment_number));

            $shipment = Shipment::with([
                'origin',
                'destination',
                'voyage.vessel.carrier',
                'voyage.stops.location',
                'voyage.vesselPositions',
                'trackingEvents.location',
                'exceptions' => fn ($q) => $q->whereIn('status', ['OPEN', 'IN_PROGRESS', 'ESCALATED']),
            ])->where('shipment_number', $number)->first();

            if ($shipment) {
                $etaInfo = $this->etaService->evaluate($shipment);
            } else {
                $notFound = true;
            }
        }

        // Statistik jaringan maritim untuk ditampilkan di landing page
        $networkStats = [
            'ports' => Location::where('status', 'active')->count(),
            'vessels' => Vessel::where('status', 'active')->count(),
            'carriers' => Carrier::where('status', 'active')->count(),
            'shipments' => Shipment::count(),
        ];

        // Ambil 1 nomor shipment terbaru sebagai tombol contoh sekali klik
        $sampleShipmentNumber = Shipment::latest()->value('shipment_number');

        return view('public.track', compact('shipment', 'etaInfo', 'notFound', 'networkStats', 'sampleShipmentNumber'));
    }
}
