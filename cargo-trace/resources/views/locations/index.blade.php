@extends('layouts.app')

@section('title', 'Daftar Pelabuhan — CargoTrace')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Data Pelabuhan (Locations)</h1>
        <p class="text-sm text-slate-500">Daftar pelabuhan asal, transit, dan tujuan beserta titik koordinat GPS.</p>
    </div>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('locations.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-4 py-2.5 rounded-md transition self-start">
            + Tambah Pelabuhan
        </a>
    @endif
</div>

<!-- Search Form -->
<form method="GET" action="{{ route('locations.index') }}" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelabuhan, kode UN/LOCODE, atau negara..."
           class="w-full sm:w-80 border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-2 rounded-md">Cari</button>
    @if(request('search'))
        <a href="{{ route('locations.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-2 rounded-md">Reset</a>
    @endif
</form>

<!-- Table -->
<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 uppercase text-xs border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Port Code</th>
                <th class="py-3 px-4">Nama Pelabuhan</th>
                <th class="py-3 px-4">Negara</th>
                <th class="py-3 px-4">Koordinat (Lat, Lng)</th>
                <th class="py-3 px-4">Status</th>
                @if(auth()->user()->isAdmin())
                    <th class="py-3 px-4 text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($locations as $loc)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono font-semibold text-sky-700">{{ $loc->port_code }}</td>
                    <td class="py-3 px-4 font-medium text-slate-900">{{ $loc->location_name }}</td>
                    <td class="py-3 px-4">{{ $loc->country }}</td>
                    <td class="py-3 px-4 font-mono text-xs text-slate-600">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                    <td class="py-3 px-4">
                        @if($loc->status === 'active')
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">Active</span>
                        @else
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-200 text-slate-700">Inactive</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('locations.edit', $loc) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('locations.destroy', $loc) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelabuhan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-6 px-4 text-center text-slate-500">Belum ada data pelabuhan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $locations->links() }}
</div>
@endsection
