@extends('layouts.app')

@section('title', 'Tambah Kapal — CargoTrace')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Tambah Kapal Baru</h1>

    <form action="{{ route('vessels.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Carrier Penyedia</label>
            <select name="carrier_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                <option value="">-- Pilih Carrier --</option>
                @foreach($carriers as $carrier)
                    <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                        {{ $carrier->carrier_name }} ({{ $carrier->country }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kapal (Unik)</label>
                <input type="text" name="vessel_code" value="{{ old('vessel_code') }}" placeholder="Contoh: VSL-MRT-03" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kapal</label>
                <input type="text" name="vessel_name" value="{{ old('vessel_name') }}" placeholder="Contoh: KM Meratus Makassar" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kapal</label>
                <input type="text" name="vessel_type" value="{{ old('vessel_type', 'Container Ship') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas (TEU)</label>
                <input type="number" name="capacity" value="{{ old('capacity', 1000) }}" min="1" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                <option value="active">Active</option>
                <option value="maintenance">Maintenance</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('vessels.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-5 py-2 rounded-md">Simpan</button>
        </div>
    </form>
</div>
@endsection
