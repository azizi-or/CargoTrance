@extends('layouts.app')

@section('title', 'Buat Permintaan Pengiriman — CargoTrace')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-1">
        {{ auth()->user()->isCustomer() ? 'Formulir Pengajuan Pengiriman Laut' : 'Input Permintaan Pengiriman (Walk-in)' }}
    </h1>
    <p class="text-sm text-slate-500 mb-6">Lengkapi data rute pelabuhan, penerima, dan rincian muatan general cargo.</p>

    <form action="{{ route('shipment-requests.store') }}" method="POST" class="space-y-6">
        @csrf

        @if(!auth()->user()->isCustomer())
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Customer (Online / Walk-in)</label>
                <select name="customer_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                            {{ $cust->customer_code }} — {{ $cust->customer_name }} ({{ $cust->user_id ? 'Online' : 'Walk-in' }})
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Rute Pelabuhan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pelabuhan Asal (Origin Port)</label>
                <select name="origin_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Pelabuhan Asal --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->port_code }}] {{ $loc->location_name }} ({{ $loc->country }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pelabuhan Tujuan (Destination Port)</label>
                <select name="destination_id" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                    <option value="">-- Pilih Pelabuhan Tujuan --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            [{{ $loc->port_code }}] {{ $loc->location_name }} ({{ $loc->country }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Data Penerima (Terpisah dari Destination Port) -->
        <div class="border-t border-slate-200 pt-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-3">Informasi Penerima Barang (Receiver)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerima</label>
                    <input type="text" name="receiver_name" value="{{ old('receiver_name') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">No. Telepon Penerima</label>
                    <input type="text" name="receiver_phone" value="{{ old('receiver_phone') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Negara Penerima</label>
                    <input type="text" name="receiver_country" value="{{ old('receiver_country', 'Indonesia') }}" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap Penerima</label>
                <textarea name="receiver_address" rows="2" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">{{ old('receiver_address') }}</textarea>
            </div>
        </div>

        <!-- Rincian Barang (Dynamic Items) -->
        <div class="border-t border-slate-200 pt-4">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Daftar Barang (General Cargo)</h2>
                <button type="button" id="add-item-btn" class="bg-slate-800 hover:bg-slate-900 text-white text-xs px-3 py-1.5 rounded">
                    + Tambah Baris Barang
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                <div class="item-row p-3 bg-slate-50 border border-slate-200 rounded-md grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Barang</label>
                        <input type="text" name="items[0][item_name]" placeholder="Contoh: Elektronik Mesin" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Deskripsi</label>
                        <input type="text" name="items[0][description]" placeholder="Pallet kayu" class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Qty</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Berat (kg)</label>
                        <input type="number" step="0.01" name="items[0][weight]" placeholder="500" min="0.01" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
                    </div>
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Vol (m³)</label>
                        <input type="number" step="0.01" name="items[0][volume]" placeholder="2.5" min="0" class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
            <textarea name="notes" rows="2" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('shipment-requests.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold px-6 py-2.5 rounded-md">
                Kirim Permintaan
            </button>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;
    document.getElementById('add-item-btn').addEventListener('click', function () {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'item-row p-3 bg-slate-50 border border-slate-200 rounded-md grid grid-cols-1 sm:grid-cols-12 gap-3';
        row.innerHTML = `
            <div class="sm:col-span-4">
                <input type="text" name="items[${itemIndex}][item_name]" placeholder="Nama Barang" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-3">
                <input type="text" name="items[${itemIndex}][description]" placeholder="Deskripsi" class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <input type="number" step="0.01" name="items[${itemIndex}][weight]" placeholder="Berat (kg)" min="0.01" required class="w-full border border-slate-300 rounded px-2.5 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-1 flex items-center gap-1">
                <input type="number" step="0.01" name="items[${itemIndex}][volume]" placeholder="m³" min="0" class="w-full border border-slate-300 rounded px-2 py-1.5 text-sm">
                <button type="button" onclick="this.closest('.item-row').remove()" class="text-rose-600 font-bold px-1">&times;</button>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    });
</script>
@endsection
