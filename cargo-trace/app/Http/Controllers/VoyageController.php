<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Location;
use App\Models\Vessel;
use App\Models\VesselPosition;
use App\Models\Voyage;
use App\Models\VoyageStop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoyageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Voyage::with(['vessel.carrier', 'origin', 'destination'])
            ->withCount('shipments')
            ->latest('departure_time');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('voyage_number', 'like', "%{$search}%")
                  ->orWhereHas('vessel', fn ($vq) => $vq->where('vessel_name', 'like', "%{$search}%"));
            });
        }

        $voyages = $query->paginate(10)->withQueryString();

        return view('voyages.index', compact('voyages'));
    }

    public function create(): View
    {
        $vessels = Vessel::with('carrier')->where('status', 'active')->orderBy('vessel_name')->get();
        $locations = Location::where('status', 'active')->orderBy('location_name')->get();

        return view('voyages.create', compact('vessels', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vessel_id' => ['required', 'exists:vessels,id'],
            'origin_id' => ['required', 'exists:locations,id'],
            'destination_id' => ['required', 'exists:locations,id', 'different:origin_id'],
            'voyage_number' => ['required', 'string', 'max:50', 'unique:voyages,voyage_number'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'status' => ['required', 'in:SCHEDULED,IN_PROGRESS,COMPLETED,CANCELLED'],
        ]);

        $validated['voyage_number'] = strtoupper($validated['voyage_number']);

        $voyage = Voyage::create($validated);

        $origin = Location::find($validated['origin_id']);
        if ($origin) {
            VesselPosition::create([
                'voyage_id' => $voyage->id,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'recorded_at' => now(),
            ]);
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_VOYAGE',
            'table_name' => 'voyages',
            'record_id' => $voyage->id,
            'new_values' => $voyage->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('voyages.show', $voyage)
            ->with('success', 'Jadwal voyage berhasil dibuat.');
    }

    public function show(Voyage $voyage): View
    {
        $voyage->load([
            'vessel.carrier',
            'origin',
            'destination',
            'stops.location',
            'vesselPositions',
            'shipments.shipmentRequest.customer',
        ]);

        $locations = Location::where('status', 'active')->orderBy('location_name')->get();

        return view('voyages.show', compact('voyage', 'locations'));
    }

    public function updateStatus(Request $request, Voyage $voyage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:SCHEDULED,IN_PROGRESS,COMPLETED,CANCELLED'],
        ]);

        $oldStatus = $voyage->status;
        $voyage->update(['status' => $validated['status']]);

        if ($validated['status'] === 'COMPLETED' && $voyage->destination) {
            VesselPosition::create([
                'voyage_id' => $voyage->id,
                'latitude' => $voyage->destination->latitude,
                'longitude' => $voyage->destination->longitude,
                'recorded_at' => now(),
            ]);
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_VOYAGE_STATUS',
            'table_name' => 'voyages',
            'record_id' => $voyage->id,
            'old_values' => ['status' => $oldStatus],
            'new_values' => ['status' => $validated['status']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Status voyage diperbarui menjadi {$validated['status']}.");
    }

    public function storeStop(Request $request, Voyage $voyage): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'stop_order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('voyage_stops')->where('voyage_id', $voyage->id),
            ],
            'estimated_arrival' => ['required', 'date'],
            'estimated_departure' => ['required', 'date', 'after_or_equal:estimated_arrival'],
        ]);

        $validated['voyage_id'] = $voyage->id;
        VoyageStop::create($validated);

        return back()->with('success', 'Pelabuhan transit berhasil ditambahkan ke voyage.');
    }

    public function storePosition(Request $request, Voyage $voyage): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'recorded_at' => ['required', 'date'],
        ]);

        $validated['voyage_id'] = $voyage->id;
        VesselPosition::create($validated);

        return back()->with('success', 'Simulasi posisi kapal berhasil dicatat.');
    }
}
