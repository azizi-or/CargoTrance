@extends('layouts.app')

@section('title', 'Dashboard — CargoTrace')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard {{ ucfirst(auth()->user()->role) }}</h1>
            <p class="text-sm text-slate-500">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>.</p>
        </div>

        <div class="flex gap-2">
            @if(auth()->user()->isCustomer() || auth()->user()->isOperator())
                <a href="{{ route('shipment-requests.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
                    + {{ auth()->user()->isCustomer() ? 'Ajukan Pengiriman' : 'Input Walk-in' }}
                </a>
            @endif
            <a href="{{ route('public.track') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-md">
                Lacak Resi Publik
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(auth()->user()->isAdmin())
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Total Shipment</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_shipments'] }}</div>
                <span class="text-xs text-sky-600">{{ $stats['in_transit'] }} sedang berlayar</span>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Kendala Aktif (Exceptions)</span>
                <div class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['open_exceptions'] }}</div>
                <span class="text-xs text-slate-500">Perlu pemantauan operator</span>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Pelabuhan &amp; Carrier</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_ports'] }} / {{ $stats['total_carriers'] }}</div>
                <span class="text-xs text-slate-500">Pelabuhan aktif &amp; mitra carrier</span>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Armada Kapal &amp; Voyage</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_vessels'] }} / {{ $stats['total_voyages'] }}</div>
                <span class="text-xs text-slate-500">Kapal terdaftar &amp; jadwal voyage</span>
            </div>
        @elseif(auth()->user()->isOperator())
            <div class="bg-white p-5 rounded-lg shadow border border-amber-200">
                <span class="text-xs font-semibold uppercase text-amber-600">Permintaan Menunggu Review</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['pending_requests'] }}</div>
                <a href="{{ route('shipment-requests.index') }}" class="text-xs text-sky-600 hover:underline">Proses sekarang &rarr;</a>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Shipment Aktif</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['active_shipments'] }}</div>
                <span class="text-xs text-slate-500">Belum berstatus DELIVERED</span>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-sky-200">
                <span class="text-xs font-semibold uppercase text-sky-600">Sedang Berlayar (In Transit)</span>
                <div class="text-3xl font-bold text-sky-700 mt-1">{{ $stats['in_transit'] }}</div>
                <span class="text-xs text-slate-500">Dalam perjalanan laut</span>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-rose-200">
                <span class="text-xs font-semibold uppercase text-rose-600">Exceptions Aktif</span>
                <div class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['open_exceptions'] }}</div>
                <span class="text-xs text-slate-500">Gangguan belum selesai</span>
            </div>
        @else
            <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
                <span class="text-xs font-semibold uppercase text-slate-400">Total Permintaan Saya</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['my_requests'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-amber-200">
                <span class="text-xs font-semibold uppercase text-amber-600">Menunggu Persetujuan</span>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['pending_requests'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-sky-200">
                <span class="text-xs font-semibold uppercase text-sky-600">Pengiriman Berjalan</span>
                <div class="text-3xl font-bold text-sky-700 mt-1">{{ $stats['active_shipments'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow border border-emerald-200">
                <span class="text-xs font-semibold uppercase text-emerald-600">Selesai (Delivered)</span>
                <div class="text-3xl font-bold text-emerald-700 mt-1">{{ $stats['delivered_shipments'] }}</div>
            </div>
        @endif
    </div>

    <!-- Tabel Permintaan Menunggu (Khusus Operator) -->
    @if(auth()->user()->isOperator() && $pendingRequests->count() > 0)
        <div class="bg-white rounded-lg shadow border border-amber-200 overflow-x-auto">
            <div class="p-4 border-b border-slate-200 flex justify-between items-center">
                <h2 class="font-bold text-slate-900 text-sm uppercase">Permintaan Pengiriman Perlu Review</h2>
                <a href="{{ route('shipment-requests.index') }}" class="text-xs text-sky-600 hover:underline">Lihat Semua</a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="py-2.5 px-4">ID</th>
                        <th class="py-2.5 px-4">Customer</th>
                        <th class="py-2.5 px-4">Rute</th>
                        <th class="py-2.5 px-4">Status</th>
                        <th class="py-2.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($pendingRequests as $req)
                        <tr>
                            <td class="py-2.5 px-4 font-mono font-semibold">#{{ $req->id }}</td>
                            <td class="py-2.5 px-4">{{ $req->customer->customer_name }}</td>
                            <td class="py-2.5 px-4">{{ $req->origin->port_code }} &rarr; {{ $req->destination->port_code }}</td>
                            <td class="py-2.5 px-4"><span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-800 font-semibold">{{ $req->status }}</span></td>
                            <td class="py-2.5 px-4 text-right">
                                <a href="{{ route('shipment-requests.show', $req) }}" class="text-sky-600 hover:underline font-medium">Review</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Shipment Terbaru -->
    <div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
        <div class="p-4 border-b border-slate-200 flex justify-between items-center">
            <h2 class="font-bold text-slate-900 text-sm uppercase">Shipment Terbaru</h2>
            <a href="{{ route('shipments.index') }}" class="text-xs text-sky-600 hover:underline">Lihat Semua</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                <tr>
                    <th class="py-2.5 px-4">Shipment Number</th>
                    <th class="py-2.5 px-4">Rute</th>
                    <th class="py-2.5 px-4">Status</th>
                    <th class="py-2.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($recentShipments as $ship)
                    <tr>
                        <td class="py-2.5 px-4 font-mono font-bold text-sky-700">{{ $ship->shipment_number }}</td>
                        <td class="py-2.5 px-4">{{ $ship->origin->port_code }} &rarr; {{ $ship->destination->port_code }}</td>
                        <td class="py-2.5 px-4"><span class="px-2 py-0.5 text-xs rounded-full bg-sky-100 text-sky-800 font-semibold">{{ $ship->status }}</span></td>
                        <td class="py-2.5 px-4 text-right">
                            <a href="{{ route('shipments.show', $ship) }}" class="text-sky-600 hover:underline font-medium">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-5 px-4 text-center text-slate-500">Belum ada data shipment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
