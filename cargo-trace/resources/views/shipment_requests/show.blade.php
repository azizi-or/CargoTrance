@extends('layouts.app')

@section('title', 'Detail Permintaan #' . $shipmentRequest->id . ' — CargoTrace')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 border-b border-slate-200 pb-4 mb-4">
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Permintaan Pengiriman ({{ $shipmentRequest->request_channel }})</span>
                <h1 class="text-2xl font-bold text-slate-900">Request #{{ $shipmentRequest->id }}</h1>
                <p class="text-sm text-slate-600">Customer: <strong>{{ $shipmentRequest->customer->customer_name }}</strong> ({{ $shipmentRequest->customer->customer_code }})</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 text-xs font-bold rounded-full bg-sky-100 text-sky-800">{{ $shipmentRequest->status }}</span>
                @if($shipmentRequest->shipment)
                    <div class="mt-2">
                        <a href="{{ route('shipments.show', $shipmentRequest->shipment) }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                            Lihat Shipment: {{ $shipmentRequest->shipment->shipment_number }} &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mb-6">
            <div class="p-4 bg-slate-50 rounded border border-slate-200">
                <h3 class="font-bold text-slate-800 mb-2">Rute Pelabuhan</h3>
                <p><span class="text-slate-500">Asal:</span> <strong>[{{ $shipmentRequest->origin->port_code }}] {{ $shipmentRequest->origin->location_name }}</strong></p>
                <p><span class="text-slate-500">Tujuan:</span> <strong>[{{ $shipmentRequest->destination->port_code }}] {{ $shipmentRequest->destination->location_name }}</strong></p>
            </div>

            <div class="p-4 bg-slate-50 rounded border border-slate-200">
                <h3 class="font-bold text-slate-800 mb-2">Penerima (Receiver)</h3>
                <p><strong>{{ $shipmentRequest->receiver_name }}</strong> ({{ $shipmentRequest->receiver_phone }})</p>
                <p class="text-slate-600">{{ $shipmentRequest->receiver_address }}, {{ $shipmentRequest->receiver_country }}</p>
            </div>
        </div>

        @if($shipmentRequest->notes)
            <div class="mb-6 p-3 bg-amber-50 border border-amber-200 rounded text-sm text-amber-900">
                <strong>Catatan:</strong> {{ $shipmentRequest->notes }}
            </div>
        @endif

        <h3 class="font-bold text-slate-800 text-sm uppercase mb-2">Daftar Barang</h3>
        <div class="overflow-x-auto border border-slate-200 rounded">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="py-2 px-3">Nama Barang</th>
                        <th class="py-2 px-3">Deskripsi</th>
                        <th class="py-2 px-3">Qty</th>
                        <th class="py-2 px-3">Berat (kg)</th>
                        <th class="py-2 px-3">Volume (m³)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($shipmentRequest->items as $item)
                        <tr>
                            <td class="py-2 px-3 font-medium">{{ $item->item_name }}</td>
                            <td class="py-2 px-3 text-slate-600">{{ $item->description ?? '-' }}</td>
                            <td class="py-2 px-3">{{ $item->quantity }}</td>
                            <td class="py-2 px-3">{{ number_format($item->weight, 2) }}</td>
                            <td class="py-2 px-3">{{ $item->volume ? number_format($item->volume, 2) : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel Aksi Operator (Approve / Revisi / Tolak) -->
    @if(auth()->user()->isOperator() && in_array($shipmentRequest->status, ['PENDING', 'NEEDS_REVISION']))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Form Setujui & Buat Shipment -->
            <div class="bg-white p-6 rounded-lg shadow border border-emerald-200">
                <h2 class="text-lg font-bold text-emerald-900 mb-3">Setujui &amp; Buat Shipment Resmi</h2>
                <form action="{{ route('shipment-requests.approve', $shipmentRequest) }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Pilih Voyage (Opsional saat approve)</label>
                        <select name="voyage_id" class="w-full border border-slate-300 rounded px-3 py-2">
                            <option value="">-- Tentukan Nanti (Status CREATED) --</option>
                            @foreach($voyages as $voyage)
                                <option value="{{ $voyage->id }}">
                                    {{ $voyage->voyage_number }} — {{ $voyage->vessel->vessel_name }} ({{ $voyage->origin->port_code }} &rarr; {{ $voyage->destination->port_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Expected Departure</label>
                        <input type="datetime-local" name="expected_departure" required class="w-full border border-slate-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Expected Arrival</label>
                        <input type="datetime-local" name="expected_arrival" required class="w-full border border-slate-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Catatan Persetujuan</label>
                        <input type="text" name="notes" class="w-full border border-slate-300 rounded px-3 py-2">
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded">
                        Approve &amp; Generate Shipment
                    </button>
                </form>
            </div>

            <!-- Form Revisi / Tolak -->
            <div class="bg-white p-6 rounded-lg shadow border border-amber-200">
                <h2 class="text-lg font-bold text-amber-900 mb-3">Kembalikan untuk Revisi / Tolak</h2>
                <form action="{{ route('shipment-requests.review', $shipmentRequest) }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Keputusan</label>
                        <select name="status" required class="w-full border border-slate-300 rounded px-3 py-2">
                            <option value="NEEDS_REVISION">NEEDS_REVISION (Minta Customer Revisi)</option>
                            <option value="REJECTED">REJECTED (Tolak Permintaan)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Alasan / Catatan Operator</label>
                        <textarea name="notes" rows="4" required placeholder="Jelaskan alasan revisi atau penolakan..." class="w-full border border-slate-300 rounded px-3 py-2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2.5 rounded">
                        Kirim Keputusan Review
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
