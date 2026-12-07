@extends('layouts.app')

@section('title', 'Buat Jadwal Voyage — CargoTrace')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Buat Jadwal Voyage Baru</h1>

    <form action="{{ route('voyages.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Voyage Number (Unik)</label>
                <input type="text" name="voyage_number" value="{{ old('voyage_number') }}" placeholder="Contoh: VOY-2026-003" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Kapal (Vessel)</label>
                <select name="vessel_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Kapal Aktif --</option>
                    @foreach($vessels as $vessel)
                        <option value="{{ $vessel->id }}" {{ old('vessel_id') == $vessel->id ? 'selected' : '' }}>
                            {{ $vessel->vessel_name }} ({{ $vessel->carrier->carrier_name }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pelabuhan Asal</label>
                <select name="origin_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Asal --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->port_code }}] {{ $loc->location_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pelabuhan Tujuan Utama</label>
                <select name="destination_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Tujuan --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->port_code }}] {{ $loc->location_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Berangkat (Departure)</label>
                <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Tiba (Arrival)</label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status Awal</label>
            <select name="status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                <option value="SCHEDULED">SCHEDULED</option>
                <option value="IN_PROGRESS">IN_PROGRESS</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('voyages.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-5 py-2 rounded-md">Simpan Voyage</button>
        </div>
    </form>
</div>
@endsection
