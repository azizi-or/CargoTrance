<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentRequest;
use App\Models\Vessel;
use App\Models\Voyage;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $stats = [];
        $recentShipments = collect();
        $pendingRequests = collect();

        if ($user->isAdmin()) {
            $stats = [
                'total_shipments' => Shipment::count(),
                'in_transit' => Shipment::where('status', 'IN_TRANSIT')->count(),
                'delivered' => Shipment::where('status', 'DELIVERED')->count(),
                'open_exceptions' => ShipmentException::whereIn('status', ['OPEN', 'IN_PROGRESS', 'ESCALATED'])->count(),
                'total_ports' => Location::count(),
                'total_carriers' => Carrier::count(),
                'total_vessels' => Vessel::count(),
                'total_voyages' => Voyage::count(),
            ];
            $recentShipments = Shipment::with(['origin', 'destination', 'shipmentRequest.customer'])
                ->latest()->take(5)->get();
        } elseif ($user->isOperator()) {
            $stats = [
                'pending_requests' => ShipmentRequest::whereIn('status', ['PENDING', 'NEEDS_REVISION'])->count(),
                'active_shipments' => Shipment::where('status', '!=', 'DELIVERED')->count(),
                'in_transit' => Shipment::where('status', 'IN_TRANSIT')->count(),
                'open_exceptions' => ShipmentException::whereIn('status', ['OPEN', 'IN_PROGRESS', 'ESCALATED'])->count(),
            ];
            $pendingRequests = ShipmentRequest::with(['customer', 'origin', 'destination'])
                ->whereIn('status', ['PENDING', 'NEEDS_REVISION'])
                ->latest()->take(5)->get();
            $recentShipments = Shipment::with(['origin', 'destination', 'shipmentRequest.customer'])
                ->latest()->take(5)->get();
        } else {
            $customerId = $user->customer?->id ?? 0;
            $stats = [
                'my_requests' => ShipmentRequest::where('customer_id', $customerId)->count(),
                'pending_requests' => ShipmentRequest::where('customer_id', $customerId)
                    ->whereIn('status', ['PENDING', 'NEEDS_REVISION'])->count(),
                'active_shipments' => Shipment::whereHas('shipmentRequest', fn ($q) => $q->where('customer_id', $customerId))
                    ->where('status', '!=', 'DELIVERED')->count(),
                'delivered_shipments' => Shipment::whereHas('shipmentRequest', fn ($q) => $q->where('customer_id', $customerId))
                    ->where('status', 'DELIVERED')->count(),
            ];
            $recentShipments = Shipment::with(['origin', 'destination', 'voyage.vessel'])
                ->whereHas('shipmentRequest', fn ($q) => $q->where('customer_id', $customerId))
                ->latest()->take(5)->get();
        }

        return view('dashboard', compact('stats', 'recentShipments', 'pendingRequests'));
    }
}
