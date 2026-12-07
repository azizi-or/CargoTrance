@extends('layouts.app')

@section('title', 'Edit Pelabuhan — CargoTrace')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Edit Pelabuhan: {{ $location->location_name }}</h1>

    <form action="{{ route('locations.update', $location) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pelabuhan</label>
            <input type="text" name="location_name" value="{{ old('location_name', $location->location_name) }}" required
                   class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Port Code (Unik)</label>
                <input type="text" name="port_code" value="{{ old('port_code', $location->port_code) }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Negara</label>
                <input type="text" name="country" value="{{ old('country', $location->country) }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $location->latitude) }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $location->longitude) }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                <option value="active" {{ old('status', $location->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $location->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('locations.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:text-slate-900">Batal</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-5 py-2 rounded-md">Perbarui</button>
        </div>
    </form>
</div>
@endsection
