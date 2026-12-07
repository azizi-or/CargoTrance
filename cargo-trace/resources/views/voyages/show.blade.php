@extends('layouts.app')

@section('title', 'Voyage ' . $voyage->voyage_number . ' — CargoTrace')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header & Update Status Voyage -->
    <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 border-b border-slate-200 pb-4 mb-4">
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Vessel Voyage Schedule</span>
                <h1 class="text-2xl font-mono font-bold text-sky-700">{{ $voyage->voyage_number }}</h1>
                <p class="text-sm text-slate-600">
                    Kapal: <strong>{{ $voyage->vessel->vessel_name }}</strong> ({{ $voyage->vessel->carrier->carrier_name }})
                </p>
            </div>

            <form action="{{ route('voyages.update-status', $voyage) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="border border-slate-300 rounded px-3 py-2 text-sm font-semibold">
                    @foreach(['SCHEDULED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'] as $st)
                        <option value="{{ $st }}" {{ $voyage->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded">
                    Update Status
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="p-3 bg-slate-50 rounded border border-slate-200">
                <span class="text-slate-500 block text-xs">Pelabuhan Asal</span>
                <strong>[{{ $voyage->origin->port_code }}] {{ $voyage->origin->location_name }}</strong>
                <div class="text-xs text-slate-500 mt-1">ETD: {{ $voyage->departure_time->format('d M Y H:i') }}</div>
            </div>
            <div class="p-3 bg-slate-50 rounded border border-slate-200">
                <span class="text-slate-500 block text-xs">Pelabuhan Tujuan Utama</span>
                <strong>[{{ $voyage->destination->port_code }}] {{ $voyage->destination->location_name }}</strong>
                <div class="text-xs text-slate-500 mt-1">ETA: {{ $voyage->arrival_time->format('d M Y H:i') }}</div>
            </div>
            <div class="p-3 bg-slate-50 rounded border border-slate-200">
                <span class="text-slate-500 block text-xs">Total Muatan Terdaftar</span>
                <strong>{{ $voyage->shipments->count() }} Shipment</strong>
                <div class="text-xs text-slate-500 mt-1">Kapasitas Kapal: {{ number_format($voyage->vessel->capacity) }} TEU</div>
            </div>
        </div>
    </div>

    <!-- Peta Real-Time Voyage -->
    <x-vessel-map
        mapId="voyage-live-map"
        :origin="$voyage->origin"
        :destination="$voyage->destination"
        :stops="$voyage->stops"
        :positions="$voyage->vesselPositions"
        :apiUrl="route('api.voyages.positions', $voyage)"
        :simulateUrl="route('api.voyages.simulate-step', $voyage)"
        :vesselName="$voyage->vessel->vessel_name"
    />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pelabuhan Transit (Voyage Stops) -->
        <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-3">Pelabuhan Transit (Voyage Stops)</h2>

            <form action="{{ route('voyages.stops.store', $voyage) }}" method="POST" class="space-y-3 mb-5 pb-5 border-b border-slate-200 text-sm">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Pelabuhan Singgah</label>
                        <select name="location_id" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">[{{ $loc->port_code }}] {{ $loc->location_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Urutan Ke-</label>
                        <input type="number" name="stop_order" value="{{ $voyage->stops->count() + 1 }}" min="1" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Est. Tiba</label>
                        <input type="datetime-local" name="estimated_arrival" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Est. Berangkat</label>
                        <input type="datetime-local" name="estimated_departure" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                    </div>
                </div>
                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold px-4 py-2 rounded">
                    + Tambah Pelabuhan Transit
                </button>
            </form>

            <div class="space-y-2 text-sm">
                @forelse($voyage->stops as $stop)
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded flex justify-between items-center">
                        <div>
                            <span class="font-bold text-sky-700">#{{ $stop->stop_order }}</span>
                            <strong>{{ $stop->location->location_name }}</strong> ({{ $stop->location->port_code }})
                            <div class="text-xs text-slate-500">
                                Tiba: {{ $stop->estimated_arrival->format('d M H:i') }} | Berangkat: {{ $stop->estimated_departure->format('d M H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Direct voyage (belum ada pelabuhan transit).</p>
                @endforelse
            </div>
        </div>

        <!-- Simulasi Posisi Kapal Manual -->
        <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-3">Input Koordinat Manual (GPS Log)</h2>

            <form action="{{ route('voyages.positions.store', $voyage) }}" method="POST" class="space-y-3 mb-5 pb-5 border-b border-slate-200 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" placeholder="-6.5000000" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" placeholder="110.2000000" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Waktu Pencatatan</label>
                    <input type="datetime-local" name="recorded_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full border border-slate-300 rounded px-2.5 py-1.5">
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded">
                    + Catat Posisi Kapal
                </button>
            </form>

            <div class="max-h-56 overflow-y-auto space-y-2 text-xs">
                @forelse($voyage->vesselPositions->sortByDesc('recorded_at') as $pos)
                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded flex justify-between font-mono">
                        <span>Lat: {{ $pos->latitude }}, Lng: {{ $pos->longitude }}</span>
                        <span class="text-slate-500">{{ $pos->recorded_at->format('d M Y H:i') }}</span>
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada riwayat koordinat kapal.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
