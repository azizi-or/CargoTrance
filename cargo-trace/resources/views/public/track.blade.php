@extends('layouts.app')

@section('title', 'CargoTrace — Real-Time Maritime Shipment Visibility')
@section('main-class', 'w-full')

@section('content')
<!-- HERO SECTION FULL-BLEED -->
<section class="relative overflow-hidden bg-slate-950 text-white border-b border-slate-800">
    <!-- Decorative Ocean Glow & Grid -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-sky-500/20 via-blue-900/10 to-slate-950 pointer-events-none"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Hero Copy & Search Box -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-300 text-xs font-semibold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    LIVE AIS &amp; MARITIME SHIPMENT VISIBILITY
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight leading-[1.12] text-white">
                    Pantau Pergerakan Kargo Laut Anda Secara <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-300">Real-Time.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                    Transparansi penuh dari pelabuhan muat hingga pelabuhan bongkar. Lacak posisi GPS kapal langsung di peta, cek estimasi tiba (ETA) deterministik, dan dapatkan peringatan kendala perjalanan secara instan.
                </p>

                <!-- Glass Tracking Search Card -->
                <div id="tracking-box" class="bg-white/10 backdrop-blur-md border border-white/15 p-3 sm:p-4 rounded-2xl shadow-2xl">
                    <form action="{{ route('public.track') }}#hasil-lacak" method="GET" class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                                </svg>
                            </div>
                            <input type="text" id="shipment_number_input" name="shipment_number" value="{{ request('shipment_number') }}"
                                   placeholder="Masukkan Nomor Shipment (cth: CT-20261130-XXXXXX)" required
                                   class="w-full bg-white text-slate-900 placeholder-slate-400 rounded-xl pl-11 pr-4 py-3.5 text-sm font-mono uppercase font-semibold focus:outline-none focus:ring-2 focus:ring-sky-400">
                        </div>
                        <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold px-7 py-3.5 rounded-xl text-sm shadow-lg shadow-sky-500/25 transition flex items-center justify-center gap-2 shrink-0">
                            <span>Lacak Kargo</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </form>

                    @if($sampleShipmentNumber)
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300 px-1">
                            <span>Ingin langsung mencoba fitur peta live?</span>
                            <button type="button"
                                    onclick="document.getElementById('shipment_number_input').value='{{ $sampleShipmentNumber }}'; this.closest('#tracking-box').querySelector('form').submit();"
                                    class="inline-flex items-center gap-1.5 text-sky-300 hover:text-white font-mono font-semibold bg-sky-500/15 hover:bg-sky-500/25 border border-sky-400/30 px-2.5 py-1 rounded-md transition">
                                <span>Coba Resi: {{ $sampleShipmentNumber }}</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Hero Visual Card (Live Telemetry Preview) -->
            <div class="lg:col-span-5">
                <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-2xl relative overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span class="ml-2 text-xs font-mono text-slate-400">MARITIME-TELEMETRY // LIVE</span>
                        </div>
                        <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                            ACTIVE NETWORK
                        </span>
                    </div>

                    <!-- Simulated Radar Route Graphic -->
                    <div class="bg-slate-950 rounded-xl p-4 border border-slate-800/80 mb-5">
                        <div class="flex justify-between items-center text-xs mb-3">
                            <div>
                                <span class="text-slate-500 block text-[10px] uppercase">Origin Port</span>
                                <span class="font-mono font-bold text-emerald-400">IDBLW &bull; Belawan</span>
                            </div>
                            <div class="text-center">
                                <span class="px-2 py-0.5 rounded bg-sky-500/15 text-sky-400 font-mono text-[10px]">IN TRANSIT</span>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-500 block text-[10px] uppercase">Destination Port</span>
                                <span class="font-mono font-bold text-rose-400">IDTPP &bull; Tg. Priok</span>
                            </div>
                        </div>

                        <!-- Progress Bar with Ship Icon -->
                        <div class="relative py-3">
                            <div class="h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full w-2/3 bg-gradient-to-r from-emerald-400 via-sky-400 to-blue-500 rounded-full"></div>
                            </div>
                            <div class="absolute top-1/2 left-2/3 -translate-x-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-sky-500 border-2 border-slate-950 flex items-center justify-center shadow-lg shadow-sky-500/50 text-xs">
                                &#9973;
                            </div>
                        </div>

                        <div class="flex justify-between text-[11px] text-slate-400 font-mono mt-1">
                            <span>GPS: -2.4128, 105.8910</span>
                            <span class="text-emerald-400">ETA: ON SCHEDULE</span>
                        </div>
                    </div>

                    <!-- Network Metrics -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-800/50 border border-slate-800 rounded-xl p-3.5">
                            <div class="text-2xl font-extrabold text-white">{{ $networkStats['ports'] }}</div>
                            <div class="text-xs text-slate-400">Pelabuhan Terhubung</div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-800 rounded-xl p-3.5">
                            <div class="text-2xl font-extrabold text-sky-400">{{ $networkStats['vessels'] }}</div>
                            <div class="text-xs text-slate-400">Armada Kapal Aktif</div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-800 rounded-xl p-3.5">
                            <div class="text-2xl font-extrabold text-emerald-400">{{ $networkStats['carriers'] }}</div>
                            <div class="text-xs text-slate-400">Mitra Carrier Resmi</div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-800 rounded-xl p-3.5">
                            <div class="text-2xl font-extrabold text-amber-400">{{ $networkStats['shipments'] }}</div>
                            <div class="text-xs text-slate-400">Total Pengiriman</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HASIL PELACAKAN (MUNCUL JIKA USER MENCARI RESI) -->
<div id="hasil-lacak" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($notFound)
        <div class="mt-8 bg-rose-50 border border-rose-300 text-rose-900 p-6 rounded-2xl shadow-sm flex items-start gap-3">
            <svg class="w-6 h-6 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <h3 class="font-bold text-base">Nomor Shipment Tidak Ditemukan</h3>
                <p class="text-sm mt-1">
                    Nomor pengiriman <span class="font-mono font-bold bg-rose-100 px-1.5 py-0.5 rounded">{{ strtoupper(request('shipment_number')) }}</span> tidak terdaftar atau belum disetujui oleh operator. Periksa kembali kode resi Anda.
                </p>
            </div>
        </div>
    @endif

    @if($shipment)
        <div class="mt-10 bg-white p-6 sm:p-8 rounded-2xl shadow-lg border border-slate-200 space-y-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-slate-200 pb-5 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-600">Hasil Pelacakan Resmi</span>
                    <h2 class="text-2xl sm:text-3xl font-mono font-extrabold text-slate-900 mt-0.5">{{ $shipment->shipment_number }}</h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Rute: <strong>[{{ $shipment->origin->port_code }}] {{ $shipment->origin->location_name }}</strong>
                        <span class="mx-1.5 text-sky-500">&rarr;</span>
                        <strong>[{{ $shipment->destination->port_code }}] {{ $shipment->destination->location_name }}</strong>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($etaInfo['is_delayed'])
                        <span class="px-3.5 py-1.5 text-xs font-bold rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                            DELAYED (+{{ $etaInfo['delay_hours'] }} jam)
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                            ON TIME
                        </span>
                    @endif
                    <span class="px-3.5 py-1.5 text-xs font-bold rounded-full bg-sky-100 text-sky-800 border border-sky-200">
                        {{ $shipment->status }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-xs font-semibold uppercase text-slate-400 block mb-1">Kapal &amp; Carrier</span>
                    @if($shipment->voyage)
                        <strong class="text-slate-900 text-base">{{ $shipment->voyage->vessel->vessel_name }}</strong>
                        <div class="text-xs text-slate-600 mt-0.5">{{ $shipment->voyage->vessel->carrier->carrier_name }} &bull; {{ $shipment->voyage->voyage_number }}</div>
                    @else
                        <span class="text-slate-500 italic">Menunggu penjadwalan kapal</span>
                    @endif
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-xs font-semibold uppercase text-slate-400 block mb-1">Jadwal Tiba Awal (Expected)</span>
                    <strong class="text-slate-900 text-base">{{ $etaInfo['expected_arrival']->format('d M Y, H:i') }}</strong>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-xs font-semibold uppercase text-slate-400 block mb-1">Estimasi Tiba Terkini (ETA)</span>
                    <strong class="text-base {{ $etaInfo['is_delayed'] ? 'text-rose-700' : 'text-emerald-700' }}">
                        {{ $etaInfo['estimated_arrival']->format('d M Y, H:i') }}
                    </strong>
                </div>
            </div>

            @if($shipment->exceptions->count() > 0)
                <div class="p-4 bg-amber-50 border border-amber-300 rounded-xl text-sm text-amber-950">
                    <strong class="block mb-1 font-bold">Pemberitahuan Gangguan Perjalanan Aktif:</strong>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach($shipment->exceptions as $ex)
                            <li><strong>[{{ $ex->severity }} - {{ $ex->exception_type }}]</strong> {{ $ex->description }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Peta Real-Time Publik -->
            <x-vessel-map
                mapId="public-live-map"
                :origin="$shipment->origin"
                :destination="$shipment->destination"
                :stops="$shipment->voyage ? $shipment->voyage->stops : collect()"
                :positions="$shipment->voyage ? $shipment->voyage->vesselPositions : collect()"
                :apiUrl="route('api.shipments.tracking', $shipment->shipment_number)"
                :simulateUrl="null"
                :vesselName="$shipment->voyage?->vessel?->vessel_name ?? 'Menunggu Penetapan Kapal'"
            />

            <div>
                <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wider mb-4">Riwayat Perjalanan (Tracking Timeline)</h3>
                <div class="space-y-4 border-l-2 border-sky-500 pl-5 ml-2">
                    @foreach($shipment->trackingEvents as $event)
                        <div class="relative text-sm">
                            <span class="absolute -left-[25px] top-1.5 w-2.5 h-2.5 rounded-full bg-sky-500 ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-sky-700">{{ $event->event_type }}</span>
                                <span class="text-xs text-slate-400">{{ $event->event_time->format('d M Y H:i') }}</span>
                                @if($event->location)
                                    <span class="text-xs px-2 py-0.5 bg-slate-100 rounded-md font-medium text-slate-700">{{ $event->location->location_name }}</span>
                                @endif
                            </div>
                            <p class="text-slate-600 mt-0.5">{{ $event->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<!-- KEUNGGULAN & ALUR KERJA PLATFORM -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    <!-- 3 Feature Highlights -->
    <div>
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Mengapa CargoTrace?</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Kendali Penuh Atas Rantai Pasok Maritim Anda</h2>
            <p class="text-sm text-slate-500 mt-2">Dirancang khusus untuk memantau pengiriman general cargo antar-pelabuhan secara akurat, transparan, dan teraudit.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Live GPS Vessel Tracking</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Visualisasi koordinat kapal secara langsung di peta interaktif lengkap dengan titik pelabuhan asal, pelabuhan transit, dan pelabuhan tujuan.
                </p>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Evaluasi ETA Deterministik</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Perhitungan selisih waktu kedatangan otomatis yang mendeteksi status <span class="font-semibold text-emerald-700">ON TIME</span> maupun <span class="font-semibold text-rose-700">DELAYED</span> hingga hitungan jam.
                </p>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Manajemen Gangguan &amp; Notifikasi</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Setiap kendala cuaca, antrean pelabuhan, atau bea cukai tercatat rapi dan langsung mengirimkan pemberitahuan ke dashboard pelanggan.
                </p>
            </div>
        </div>
    </div>

    <!-- CTA Banner -->
    @guest
        <div class="bg-gradient-to-r from-slate-900 via-slate-900 to-sky-950 rounded-2xl p-8 sm:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl border border-slate-800">
            <div class="space-y-2 text-center md:text-left">
                <h3 class="text-2xl font-extrabold">Siap Mengirim Kargo Antar-Pelabuhan?</h3>
                <p class="text-sm text-slate-300 max-w-xl">
                    Daftarkan akun perusahaan atau personal Anda untuk mengajukan permintaan pengiriman secara online dan memantau seluruh riwayat muatan dalam satu dashboard.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('register') }}" class="bg-sky-500 hover:bg-sky-400 text-white font-bold px-6 py-3 rounded-xl text-sm transition shadow-lg shadow-sky-500/20">
                    Daftar Akun Gratis
                </a>
                <a href="{{ route('login') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3 rounded-xl text-sm border border-white/15 transition">
                    Login Portal
                </a>
            </div>
        </div>
    @endguest
</section>
@endsection
