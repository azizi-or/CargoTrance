@extends('layouts.app')

@section('title', 'Daftar Kapal — CargoTrace')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Data Kapal (Vessels)</h1>
        <p class="text-sm text-slate-500">Armada kapal laut milik masing-masing carrier.</p>
    </div>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('vessels.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-4 py-2.5 rounded-md transition self-start">
            + Tambah Kapal
        </a>
    @endif
</div>

<form method="GET" action="{{ route('vessels.index') }}" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kapal, kode kapal, atau tipe..."
           class="w-full sm:w-80 border border-slate-300 rounded-md px-3 py-2 text-sm">
    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-2 rounded-md">Cari</button>
    @if(request('search'))
        <a href="{{ route('vessels.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-2 rounded-md">Reset</a>
    @endif
</form>

<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 uppercase text-xs border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">Kode Kapal</th>
                <th class="py-3 px-4">Nama Kapal</th>
                <th class="py-3 px-4">Carrier</th>
                <th class="py-3 px-4">Tipe Kapal</th>
                <th class="py-3 px-4">Kapasitas</th>
                <th class="py-3 px-4">Status</th>
                @if(auth()->user()->isAdmin())
                    <th class="py-3 px-4 text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($vessels as $vessel)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono font-semibold text-sky-700">{{ $vessel->vessel_code }}</td>
                    <td class="py-3 px-4 font-medium text-slate-900">{{ $vessel->vessel_name }}</td>
                    <td class="py-3 px-4">{{ $vessel->carrier->carrier_name }}</td>
                    <td class="py-3 px-4">{{ $vessel->vessel_type }}</td>
                    <td class="py-3 px-4">{{ number_format($vessel->capacity) }} TEU</td>
                    <td class="py-3 px-4">
                        @if($vessel->status === 'active')
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">Active</span>
                        @elseif($vessel->status === 'maintenance')
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-amber-100 text-amber-800">Maintenance</span>
                        @else
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-200 text-slate-700">Inactive</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('vessels.edit', $vessel) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('vessels.destroy', $vessel) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kapal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-6 px-4 text-center text-slate-500">Belum ada data kapal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $vessels->links() }}</div>
@endsection
