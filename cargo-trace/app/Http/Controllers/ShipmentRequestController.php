<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Location;
use App\Models\ShipmentRequest;
use App\Models\Voyage;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use InvalidArgumentException;

class ShipmentRequestController extends Controller
{
    public function __construct(protected ShipmentService $shipmentService)
    {
    }

    public function index(): View
    {
        $user = Auth::user();
        $query = ShipmentRequest::with(['customer', 'origin', 'destination', 'shipment'])->latest();

        if ($user->isCustomer()) {
            $customerId = $user->customer?->id;
            $query->where('customer_id', $customerId ?? 0);
        }

        $requests = $query->paginate(10);

        return view('shipment_requests.index', compact('requests'));
    }

    public function create(): View
    {
        $user = Auth::user();
        $locations = Location::where('status', 'active')->orderBy('location_name')->get();
        $customers = $user->isCustomer()
            ? collect()
            : Customer::orderBy('customer_name')->get();

        return view('shipment_requests.create', compact('locations', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $rules = [
            'origin_id' => ['required', 'exists:locations,id'],
            'destination_id' => ['required', 'exists:locations,id', 'different:origin_id'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_phone' => ['required', 'string', 'max:30'],
            'receiver_address' => ['required', 'string', 'max:500'],
            'receiver_country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.weight' => ['required', 'numeric', 'min:0.01'],
            'items.*.volume' => ['nullable', 'numeric', 'min:0'],
        ];

        if (!$user->isCustomer()) {
            $rules['customer_id'] = ['required', 'exists:customers,id'];
        }

        $validated = $request->validate($rules);

        if ($user->isCustomer()) {
            if (!$user->customer) {
                return back()->withErrors(['customer' => 'Profil customer Anda belum lengkap. Hubungi administrator.']);
            }
            $validated['customer_id'] = $user->customer->id;
        }

        $shipmentRequest = $this->shipmentService->createRequest($validated, $validated['items'], $user);

        return redirect()->route('shipment-requests.show', $shipmentRequest)
            ->with('success', 'Permintaan pengiriman berhasil diajukan.');
    }

    public function show(ShipmentRequest $shipmentRequest): View
    {
        $user = Auth::user();

        // Otorisasi backend: customer hanya bisa melihat miliknya sendiri
        if ($user->isCustomer() && $shipmentRequest->customer_id !== $user->customer?->id) {
            abort(403, 'Anda tidak berhak mengakses permintaan pengiriman ini.');
        }

        $shipmentRequest->load(['customer', 'creator', 'reviewer', 'origin', 'destination', 'items', 'shipment']);
        $voyages = Voyage::with(['vessel.carrier', 'origin', 'destination'])
            ->whereIn('status', ['SCHEDULED', 'IN_PROGRESS'])
            ->orderBy('departure_time')
            ->get();

        return view('shipment_requests.show', compact('shipmentRequest', 'voyages'));
    }

    public function review(Request $request, ShipmentRequest $shipmentRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:NEEDS_REVISION,REJECTED'],
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $this->shipmentService->reviewRequest(
                $shipmentRequest,
                $validated['status'],
                $validated['notes'],
                Auth::user()
            );

            return redirect()->route('shipment-requests.show', $shipmentRequest)
                ->with('success', 'Status permintaan berhasil diperbarui.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['review' => $e->getMessage()]);
        }
    }

    public function approve(Request $request, ShipmentRequest $shipmentRequest): RedirectResponse
    {
        $validated = $request->validate([
            'voyage_id' => ['nullable', 'exists:voyages,id'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $shipment = $this->shipmentService->approveRequest($shipmentRequest, $validated, Auth::user());

            return redirect()->route('shipments.show', $shipment)
                ->with('success', "Permintaan disetujui! Shipment resmi berhasil dibuat dengan nomor {$shipment->shipment_number}.");
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['approve' => $e->getMessage()]);
        }
    }
}
