@extends('layouts.app')

@section('title', 'Permintaan Pengiriman — CargoTrace')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Permintaan Pengiriman (Shipment Requests)</h1>
        <p class="text-sm text-slate-500">Daftar pengajuan pengiriman kargo laut sebelum dikonversi menjadi shipment resmi.</p>
    </div>

    @if(auth()->user()->isCustomer() || auth()->user()->isOperator())
        <a href="{{ route('shipment-requests.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-4 py-2.5 rounded-md transition self-start">
            + {{ auth()->user()->isCustomer() ? 'Ajukan Pengiriman' : 'Input Permintaan Walk-in' }}
        </a>
    @endif
</div>

<div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 uppercase text-xs border-b border-slate-200">
            <tr>
                <th class="py-3 px-4">ID</th>
                <th class="py-3 px-4">Pengirim (Customer)</th>
                <th class="py-3 px-4">Rute Pelabuhan</th>
                <th class="py-3 px-4">Penerima</th>
                <th class="py-3 px-4">Kanal</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($requests as $req)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono font-semibold">#{{ $req->id }}</td>
                    <td class="py-3 px-4">
                        <div class="font-medium text-slate-900">{{ $req->customer->customer_name }}</div>
                        <div class="text-xs text-slate-500">{{ $req->customer->customer_code }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="font-semibold text-sky-700">{{ $req->origin->port_code }}</span>
                        <span class="text-slate-400 mx-1">&rarr;</span>
                        <span class="font-semibold text-sky-700">{{ $req->destination->port_code }}</span>
                        <div class="text-xs text-slate-500">{{ $req->origin->location_name }} ke {{ $req->destination->location_name }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <div>{{ $req->receiver_name }}</div>
                        <div class="text-xs text-slate-500">{{ $req->receiver_country }}</div>
                    </td>
                    <td class="py-3 px-4 uppercase text-xs">{{ $req->request_channel }}</td>
                    <td class="py-3 px-4">
                        @php
                            $badge = match($req->status) {
                                'PENDING' => 'bg-amber-100 text-amber-800',
                                'NEEDS_REVISION' => 'bg-orange-100 text-orange-800',
                                'APPROVED' => 'bg-emerald-100 text-emerald-800',
                                'REJECTED' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-800',
                            };
                        @endphp
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $badge }}">{{ $req->status }}</span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('shipment-requests.show', $req) }}" class="text-sky-600 hover:underline font-medium">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-6 px-4 text-center text-slate-500">Belum ada data permintaan pengiriman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $requests->links() }}</div>
@endsection
