@extends('layouts.app')

@section('title', 'Daftar Shipment — CargoTrace')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Daftar Shipment Resmi</h1>
    <p class="text-sm text-slate-500">Pemantauan pengiriman barang jalur laut beserta status ketepatan waktu (ETA).</p>
</div>

<form method="GET" action="{{ route('shipments.index') }}" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Shipment Number atau Penerima..."
           class="w-full sm:w-72 border border-slate-300 rounded-md px-3 py-2 text-sm">
    <select name="status" class="border border-slate-300 rounded-md px-3 py-2 text-sm">
        <option value="">-- Semua Status --</option>
        @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-2 rounded-md">Filter</button>
    @if(request('search') || request('status'))
        <a href="{{ route('shipments.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-2 rounded-md">Reset</a>
    @endif
</form>

<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 uppercase text-xs border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Shipment Number</th>
                <th class="py-3 px-4">Customer</th>
                <th class="py-3 px-4">Rute</th>
                <th class="py-3 px-4">Voyage / Kapal</th>
                <th class="py-3 px-4">ETA &amp; Ketepatan</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($shipments as $ship)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4">
                        <div class="font-mono font-bold text-sky-700">{{ $ship->shipment_number }}</div>
                        @if($ship->open_exceptions_count > 0)
                            <span class="inline-block mt-1 px-2 py-0.5 text-[11px] font-semibold rounded bg-rose-100 text-rose-800">
                                {{ $ship->open_exceptions_count }} Kendala Aktif
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4">{{ $ship->shipmentRequest->customer->customer_name ?? '-' }}</td>
                    <td class="py-3 px-4">
                        <span class="font-semibold">{{ $ship->origin->port_code }}</span> &rarr; <span class="font-semibold">{{ $ship->destination->port_code }}</span>
                    </td>
                    <td class="py-3 px-4 text-xs">
                        @if($ship->voyage)
                            <div class="font-semibold">{{ $ship->voyage->voyage_number }}</div>
                            <div class="text-slate-500">{{ $ship->voyage->vessel->vessel_name }}</div>
                        @else
                            <span class="text-slate-400 italic">Belum dijadwalkan</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-xs">
                        <div>{{ $ship->eta_info['estimated_arrival']->format('d M Y H:i') }}</div>
                        @if($ship->eta_info['is_delayed'])
                            <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-rose-100 text-rose-800 font-semibold">
                                DELAYED (+{{ $ship->eta_info['delay_hours'] }} jam)
                            </span>
                        @else
                            <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold">
                                ON TIME
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-sky-100 text-sky-800">{{ $ship->status }}</span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('shipments.show', $ship) }}" class="text-sky-600 hover:underline font-medium">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-6 px-4 text-center text-slate-500">Belum ada data shipment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $shipments->links() }}</div>
@endsection
