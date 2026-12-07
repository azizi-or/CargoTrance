@extends('layouts.app')

@section('title', 'Edit Carrier — CargoTrace')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Edit Carrier: {{ $carrier->carrier_name }}</h1>

    <form action="{{ route('carriers.update', $carrier) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Carrier</label>
            <input type="text" name="carrier_name" value="{{ old('carrier_name', $carrier->carrier_name) }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Negara Asal</label>
            <input type="text" name="country" value="{{ old('country', $carrier->country) }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $carrier->contact_email) }}" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $carrier->phone) }}" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                <option value="active" {{ $carrier->status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $carrier->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('carriers.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-5 py-2 rounded-md">Perbarui</button>
        </div>
    </form>
</div>
@endsection
