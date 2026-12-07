@extends('layouts.app')

@section('title', 'Jadwal Voyage — CargoTrace')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Jadwal Perjalanan Kapal (Voyages)</h1>
        <p class="text-sm text-slate-500">Manajemen rute perjalanan kapal, pelabuhan transit, dan posisi kapal.</p>
    </div>

    <a href="{{ route('voyages.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-4 py-2.5 rounded-md transition self-start">
        + Buat Jadwal Voyage
    </a>
</div>

<form method="GET" action="{{ route('voyages.index') }}" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Voyage Number atau Nama Kapal..."
           class="w-full sm:w-72 border border-slate-300 rounded-md px-3 py-2 text-sm">
    <select name="status" class="border border-slate-300 rounded-md px-3 py-2 text-sm">
        <option value="">-- Semua Status --</option>
        @foreach(['SCHEDULED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-2 rounded-md">Filter</button>
    @if(request('search') || request('status'))
        <a href="{{ route('voyages.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-2 rounded-md">Reset</a>
    @endif
</form>

<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 uppercase text-xs border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Voyage Number</th>
                <th class="py-3 px-4">Kapal &amp; Carrier</th>
                <th class="py-3 px-4">Rute Utama</th>
                <th class="py-3 px-4">Jadwal Berangkat / Tiba</th>
                <th class="py-3 px-4">Muatan</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($voyages as $voyage)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono font-bold text-sky-700">{{ $voyage->voyage_number }}</td>
                    <td class="py-3 px-4">
                        <div class="font-medium text-slate-900">{{ $voyage->vessel->vessel_name }}</div>
                        <div class="text-xs text-slate-500">{{ $voyage->vessel->carrier->carrier_name }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="font-semibold">{{ $voyage->origin->port_code }}</span> &rarr; <span class="font-semibold">{{ $voyage->destination->port_code }}</span>
                        <div class="text-xs text-slate-500">{{ $voyage->origin->location_name }} ke {{ $voyage->destination->location_name }}</div>
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-600">
                        <div>ETD: {{ $voyage->departure_time->format('d M Y H:i') }}</div>
                        <div>ETA: {{ $voyage->arrival_time->format('d M Y H:i') }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-0.5 text-xs font-semibold rounded bg-slate-100 text-slate-800">{{ $voyage->shipments_count }} Shipment</span>
                    </td>
                    <td class="py-3 px-4">
                        @php
                            $badge = match($voyage->status) {
                                'SCHEDULED' => 'bg-sky-100 text-sky-800',
                                'IN_PROGRESS' => 'bg-amber-100 text-amber-800',
                                'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                                'CANCELLED' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-800',
                            };
                        @endphp
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $badge }}">{{ $voyage->status }}</span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('voyages.show', $voyage) }}" class="text-sky-600 hover:underline font-medium">Kelola</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-6 px-4 text-center text-slate-500">Belum ada jadwal voyage.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $voyages->links() }}</div>
@endsection
