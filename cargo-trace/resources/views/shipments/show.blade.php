@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->shipment_number . ' — CargoTrace')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Ringkasan Utama Shipment -->
    <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-slate-200 pb-4 mb-4 gap-4">
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Official Maritime Shipment</span>
                <h1 class="text-2xl font-mono font-bold text-sky-700">{{ $shipment->shipment_number }}</h1>
                <p class="text-sm text-slate-600">Customer: <strong>{{ $shipment->shipmentRequest->customer->customer_name }}</strong></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($etaInfo['is_delayed'])
                    <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-rose-100 text-rose-800">
                        DELAYED (+{{ $etaInfo['delay_hours'] }} jam)
                    </span>
                @else
                    <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">
                        ON TIME
                    </span>
                @endif
                <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-sky-100 text-sky-800">{{ $shipment->status }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-6">
            <div class="p-4 bg-slate-50 rounded border border-slate-200">
                <h3 class="font-bold text-slate-800 mb-1">Rute Pelabuhan</h3>
                <p>Asal: <strong>[{{ $shipment->origin->port_code }}] {{ $shipment->origin->location_name }}</strong></p>
                <p>Tujuan: <strong>[{{ $shipment->destination->port_code }}] {{ $shipment->destination->location_name }}</strong></p>
                @if($shipment->voyage)
                    <p class="mt-2 pt-2 border-t border-slate-200 text-xs">
                        Voyage: <strong>{{ $shipment->voyage->voyage_number }}</strong><br>
                        Kapal: {{ $shipment->voyage->vessel->vessel_name }} ({{ $shipment->voyage->vessel->carrier->carrier_name }})
                    </p>
                @endif
            </div>
            <div class="p-4 bg-slate-50 rounded border border-slate-200">
                <h3 class="font-bold text-slate-800 mb-1">Jadwal &amp; Evaluasi ETA</h3>
                <p>Expected Departure: <strong>{{ $shipment->expected_departure->format('d M Y H:i') }}</strong></p>
                <p>Expected Arrival: <strong>{{ $shipment->expected_arrival->format('d M Y H:i') }}</strong></p>
                <p>Estimated Arrival: <strong class="{{ $etaInfo['is_delayed'] ? 'text-rose-700' : 'text-emerald-700' }}">{{ $etaInfo['estimated_arrival']->format('d M Y H:i') }}</strong></p>
            </div>
            <div class="p-4 bg-slate-50 rounded border border-slate-200">
                <h3 class="font-bold text-slate-800 mb-1">Penerima</h3>
                <p><strong>{{ $shipment->receiver_name }}</strong> ({{ $shipment->receiver_phone }})</p>
                <p class="text-slate-600">{{ $shipment->receiver_address }}, {{ $shipment->receiver_country }}</p>
            </div>
        </div>

        <!-- Daftar Exception / Kendala -->
        @if($shipment->exceptions->count() > 0)
            <div class="mb-6">
                <h3 class="font-bold text-rose-800 text-sm uppercase mb-2">Laporan Kendala / Exceptions ({{ $shipment->exceptions->count() }})</h3>
                <div class="space-y-3">
                    @foreach($shipment->exceptions as $ex)
                        <div class="p-4 rounded border {{ $ex->status === 'RESOLVED' ? 'bg-slate-50 border-slate-200' : 'bg-rose-50 border-rose-200' }} text-sm">
                            <div class="flex flex-wrap justify-between items-start gap-2">
                                <div>
                                    <span class="px-2 py-0.5 text-xs font-bold rounded bg-rose-600 text-white">{{ $ex->severity }}</span>
                                    <strong class="ml-1 text-slate-900">{{ $ex->exception_type }}</strong>
                                    <span class="text-xs text-slate-500 ml-2">Dilaporkan: {{ $ex->reported_at->format('d M Y H:i') }}</span>
                                </div>
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $ex->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $ex->status }}
                                </span>
                            </div>
                            <p class="mt-2 text-slate-700">{{ $ex->description }}</p>

                            @if($ex->resolution_notes)
                                <p class="mt-2 pt-2 border-t border-slate-200 text-xs text-emerald-800">
                                    <strong>Catatan Penyelesaian:</strong> {{ $ex->resolution_notes }}
                                </p>
                            @endif

                            @if(auth()->user()->isOperator() && $ex->status !== 'RESOLVED')
                                <form action="{{ route('shipments.exceptions.resolve', [$shipment, $ex]) }}" method="POST" class="mt-3 pt-3 border-t border-rose-200 flex flex-col sm:flex-row gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border border-slate-300 rounded px-2.5 py-1.5 text-xs">
                                        <option value="RESOLVED">RESOLVED (Selesai)</option>
                                        <option value="IN_PROGRESS">IN_PROGRESS (Sedang Ditangani)</option>
                                        <option value="ESCALATED">ESCALATED (Eskalasi)</option>
                                    </select>
                                    <input type="text" name="resolution_notes" required placeholder="Catatan tindakan penyelesaian..." class="flex-grow border border-slate-300 rounded px-2.5 py-1.5 text-xs">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                        Simpan Penanganan
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <h3 class="font-bold text-slate-800 text-sm uppercase mb-2">Rincian Muatan (Shipment Items)</h3>
        <div class="overflow-x-auto border border-slate-200 rounded mb-6">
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
                    @foreach($shipment->items as $item)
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

        <h3 class="font-bold text-slate-800 text-sm uppercase mb-3">Riwayat Tracking (Timeline)</h3>
        <div class="space-y-4 border-l-2 border-sky-500 pl-4 ml-2">
            @foreach($shipment->trackingEvents as $event)
                <div class="text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sky-700">{{ $event->event_type }}</span>
                        <span class="text-xs text-slate-400">{{ $event->event_time->format('d M Y H:i') }}</span>
                        @if($event->location)
                            <span class="text-xs px-2 py-0.5 bg-slate-100 rounded text-slate-700">{{ $event->location->location_name }}</span>
                        @endif
                    </div>
                    <p class="text-slate-600">{{ $event->description }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Peta Rute & Posisi Kapal Real-Time -->
    <x-vessel-map
        mapId="shipment-live-map"
        :origin="$shipment->origin"
        :destination="$shipment->destination"
        :stops="$shipment->voyage ? $shipment->voyage->stops : collect()"
        :positions="$shipment->voyage ? $shipment->voyage->vesselPositions : collect()"
        :apiUrl="route('api.shipments.tracking', $shipment->shipment_number)"
        :simulateUrl="($shipment->voyage && auth()->user()->isOperator()) ? route('api.voyages.simulate-step', $shipment->voyage) : null"
        :vesselName="$shipment->voyage?->vessel?->vessel_name ?? 'Menunggu Penetapan Kapal'"
    />

    <!-- Panel Operasional Khusus Operator -->
    @if(auth()->user()->isOperator() && $shipment->status !== 'DELIVERED')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow border border-sky-200">
                <h2 class="text-lg font-bold text-sky-900 mb-3">Tambah Tracking Event</h2>
                <form action="{{ route('shipments.tracking.store', $shipment) }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Status Shipment</label>
                            <select name="status" required class="w-full border border-slate-300 rounded px-3 py-2">
                                @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                                    <option value="{{ $st }}" {{ $shipment->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Lokasi Pelabuhan (Opsional)</label>
                            <select name="location_id" class="w-full border border-slate-300 rounded px-3 py-2">
                                <option value="">-- Di Laut / Transit --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">[{{ $loc->port_code }}] {{ $loc->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Waktu Kejadian</label>
                        <input type="datetime-local" name="event_time" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full border border-slate-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Keterangan Aktivitas</label>
                        <textarea name="description" rows="2" required placeholder="Contoh: Kapal tiba di pelabuhan transit..." class="w-full border border-slate-300 rounded px-3 py-2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2 rounded">
                        Simpan Tracking Event
                    </button>
                </form>

                @if(in_array($shipment->status, ['CREATED', 'BOOKED', 'PICKED_UP']))
                    <form action="{{ route('shipments.assign-voyage', $shipment) }}" method="POST" class="mt-4 pt-4 border-t border-slate-200 space-y-2 text-sm">
                        @csrf
                        <label class="block font-medium text-slate-700">Ubah Jadwal Voyage</label>
                        <div class="flex gap-2">
                            <select name="voyage_id" required class="flex-grow border border-slate-300 rounded px-3 py-1.5">
                                @foreach($voyages as $v)
                                    <option value="{{ $v->id }}" {{ $shipment->voyage_id == $v->id ? 'selected' : '' }}>
                                        {{ $v->voyage_number }} ({{ $v->vessel->vessel_name }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3 py-1.5 rounded">Simpan</button>
                        </div>
                    </form>
                @endif
            </div>

            <div class="bg-white p-6 rounded-lg shadow border border-rose-200">
                <h2 class="text-lg font-bold text-rose-900 mb-3">Laporkan Gangguan (Exception)</h2>
                <form action="{{ route('shipments.exceptions.store', $shipment) }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Jenis Kendala</label>
                            <select name="exception_type" required class="w-full border border-slate-300 rounded px-3 py-2">
                                <option value="WEATHER_DELAY">Cuaca Buruk (Weather Delay)</option>
                                <option value="PORT_CONGESTION">Antrean Pelabuhan (Port Congestion)</option>
                                <option value="CUSTOMS_HOLD">Tertahan Bea Cukai (Customs Hold)</option>
                                <option value="VESSEL_MECHANICAL">Kendala Mesin Kapal</option>
                                <option value="CARGO_DAMAGE">Kerusakan Muatan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Tingkat Keparahan</label>
                            <select name="severity" required class="w-full border border-slate-300 rounded px-3 py-2">
                                <option value="LOW">LOW</option>
                                <option value="MEDIUM" selected>MEDIUM</option>
                                <option value="HIGH">HIGH</option>
                                <option value="CRITICAL">CRITICAL</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Perbarui Estimasi Tiba / ETA Baru (Opsional)</label>
                        <input type="datetime-local" name="new_estimated_arrival" class="w-full border border-slate-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Deskripsi Kendala</label>
                        <textarea name="description" rows="2" required placeholder="Jelaskan kronologi gangguan dan dampaknya..." class="w-full border border-slate-300 rounded px-3 py-2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 rounded">
                        Catat Exception
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
