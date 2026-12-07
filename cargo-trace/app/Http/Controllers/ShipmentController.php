<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Voyage;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use InvalidArgumentException;

class ShipmentController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService,
        protected EtaService $etaService,
        protected ExceptionService $exceptionService
    ) {
    }

    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'voyage.vessel.carrier', 'shipmentRequest.customer', 'trackingEvents'])
            ->withCount(['exceptions as open_exceptions_count' => fn ($q) => $q->whereIn('status', ['OPEN', 'IN_PROGRESS', 'ESCALATED'])])
            ->latest();

        if ($user->isCustomer()) {
            $customerId = $user->customer?->id;
            $query->whereHas('shipmentRequest', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId ?? 0);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->paginate(10)->withQueryString();

        // Hitung evaluasi ETA untuk setiap baris
        $shipments->getCollection()->transform(function ($shipment) {
            $shipment->eta_info = $this->etaService->evaluate($shipment);
            return $shipment;
        });

        return view('shipments.index', compact('shipments'));
    }

    public function show(Shipment $shipment): View
    {
        $user = Auth::user();

        if ($user->isCustomer() && $shipment->shipmentRequest?->customer_id !== $user->customer?->id) {
            abort(403, 'Anda tidak berhak mengakses shipment ini.');
        }

        $shipment->load([
            'shipmentRequest.customer',
            'origin',
            'destination',
            'voyage.vessel.carrier',
            'voyage.stops.location',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.handler',
        ]);

        $etaInfo = $this->etaService->evaluate($shipment);

        $voyages = Voyage::with(['vessel.carrier', 'origin', 'destination'])
            ->whereIn('status', ['SCHEDULED', 'IN_PROGRESS'])
            ->orderBy('departure_time')
            ->get();

        $locations = Location::where('status', 'active')->orderBy('location_name')->get();

        return view('shipments.show', compact('shipment', 'etaInfo', 'voyages', 'locations'));
    }

    public function assignVoyage(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'voyage_id' => ['required', 'exists:voyages,id'],
        ]);

        try {
            $this->trackingService->assignVoyage($shipment, (int) $validated['voyage_id'], Auth::user());

            return back()->with('success', 'Jadwal voyage berhasil ditetapkan ke shipment.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['voyage' => $e->getMessage()]);
        }
    }

    public function storeTracking(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'event_time' => ['required', 'date'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $this->trackingService->addTrackingEvent($shipment, $validated, Auth::user());

            return back()->with('success', 'Tracking event berhasil ditambahkan.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['tracking' => $e->getMessage()]);
        }
    }

    public function storeException(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'exception_type' => ['required', 'string', 'max:100'],
            'severity' => ['required', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'new_estimated_arrival' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $this->exceptionService->reportException($shipment, $validated, Auth::user());

            return back()->with('success', 'Laporan kendala (exception) berhasil dicatat.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['exception' => $e->getMessage()]);
        }
    }

    public function resolveException(Request $request, Shipment $shipment, ShipmentException $exception): RedirectResponse
    {
        if ($exception->shipment_id !== $shipment->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:IN_PROGRESS,RESOLVED,ESCALATED'],
            'resolution_notes' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $this->exceptionService->updateExceptionStatus(
                $exception,
                $validated['status'],
                $validated['resolution_notes'],
                Auth::user()
            );

            return back()->with('success', "Status exception diperbarui menjadi {$validated['status']}.");
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['exception' => $e->getMessage()]);
        }
    }
}
