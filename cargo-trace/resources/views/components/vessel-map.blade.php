@props([
    'mapId' => 'vessel-map',
    'origin',
    'destination',
    'stops' => collect(),
    'positions' => collect(),
    'apiUrl' => null,
    'simulateUrl' => null,
    'vesselName' => 'Kapal Kargo',
])

@php
    $stopsData = $stops->map(function ($s) {
        return [
            'lat' => (float) $s->location->latitude,
            'lng' => (float) $s->location->longitude,
            'name' => $s->location->location_name,
            'code' => $s->location->port_code,
            'order' => $s->stop_order,
        ];
    })->values()->all();

    $trailData = $positions->sortBy('recorded_at')->map(function ($p) {
        return [
            (float) $p->latitude,
            (float) $p->longitude,
        ];
    })->values()->all();
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<div class="bg-white p-5 rounded-lg shadow border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
        <div>
            <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <span>Peta Pelacakan Rute &amp; Posisi Kapal Real-Time</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-100 text-emerald-800">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> LIVE GPS
                </span>
            </h3>
            <p id="{{ $mapId }}-status" class="text-xs text-slate-500">
                Memuat koordinat kapal...
            </p>
        </div>

        @if($simulateUrl)
            <button type="button" id="{{ $mapId }}-sim-btn"
                    class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold px-3.5 py-2 rounded shadow-sm transition self-start">
                Simulasikan Gerak Kapal (+1 Step)
            </button>
        @endif
    </div>

    <div id="{{ $mapId }}" class="w-full h-80 sm:h-96 rounded-md border border-slate-300 z-0"></div>

    <div class="mt-2 flex flex-wrap gap-4 text-xs text-slate-600">
        <span><strong class="text-emerald-700">&#9679;</strong> Pelabuhan Asal ({{ $origin->port_code }})</span>
        @if($stops->count() > 0)
            <span><strong class="text-amber-600">&#9679;</strong> Pelabuhan Transit ({{ $stops->count() }})</span>
        @endif
        <span><strong class="text-rose-700">&#9679;</strong> Pelabuhan Tujuan ({{ $destination->port_code }})</span>
        <span><strong class="text-sky-600">&#9650;</strong> Posisi Kapal ({{ $vesselName }})</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const origin = [{{ (float) $origin->latitude }}, {{ (float) $origin->longitude }}];
    const destination = [{{ (float) $destination->latitude }}, {{ (float) $destination->longitude }}];
    const stops = @json($stopsData);
    const initialTrail = @json($trailData);

    const map = L.map('{{ $mapId }}').setView(origin, 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Marker Pelabuhan Asal (Hijau)
    L.circleMarker(origin, {
        radius: 8, fillColor: '#059669', color: '#fff', weight: 2, fillOpacity: 1
    }).addTo(map).bindPopup('<strong>Asal:</strong> [{{ $origin->port_code }}] {{ $origin->location_name }}');

    // Marker Pelabuhan Tujuan (Merah)
    L.circleMarker(destination, {
        radius: 8, fillColor: '#e11d48', color: '#fff', weight: 2, fillOpacity: 1
    }).addTo(map).bindPopup('<strong>Tujuan:</strong> [{{ $destination->port_code }}] {{ $destination->location_name }}');

    // Garis Rute Terencana (Putus-putus abu-abu)
    const plannedCoords = [origin];
    stops.forEach(s => {
        const pt = [s.lat, s.lng];
        plannedCoords.push(pt);
        L.circleMarker(pt, {
            radius: 6, fillColor: '#d97706', color: '#fff', weight: 2, fillOpacity: 1
        }).addTo(map).bindPopup(`<strong>Transit #${s.order}:</strong> [${s.code}] ${s.name}`);
    });
    plannedCoords.push(destination);

    L.polyline(plannedCoords, { color: '#94a3b8', weight: 2, dashArray: '6, 6' }).addTo(map);

    // Garis Jejak Aktual Kapal (Biru solid)
    const actualPolyline = L.polyline(initialTrail.length ? initialTrail : [origin], {
        color: '#0284c7', weight: 4
    }).addTo(map);

    // Ikon Kapal Custom
    const vesselIcon = L.divIcon({
        html: `<div style="background:#0284c7;color:white;width:28px;height:28px;border-radius:9999px;display:flex;align-items:center;justify-content:center;border:3px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.4);font-size:14px;">&#9973;</div>`,
        className: '',
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    const startPos = initialTrail.length ? initialTrail[initialTrail.length - 1] : origin;
    const vesselMarker = L.marker(startPos, { icon: vesselIcon }).addTo(map)
        .bindPopup('<strong>{{ $vesselName }}</strong><br>Posisi Terkini');

    const bounds = L.latLngBounds(plannedCoords);
    map.fitBounds(bounds, { padding: [40, 40] });

    const statusEl = document.getElementById('{{ $mapId }}-status');
    statusEl.textContent = `Koordinat Terkini: ${startPos[0].toFixed(5)}, ${startPos[1].toFixed(5)}`;

    // Polling Real-Time dari REST API
    const apiUrl = @json($apiUrl);
    async function refreshPosition() {
        if (!apiUrl) return;
        try {
            const res = await fetch(apiUrl);
            if (!res.ok) return;
            const data = await res.json();
            const voyageData = data.voyage ? data.voyage : data;

            if (voyageData && voyageData.latest_position) {
                const pos = [voyageData.latest_position.lat, voyageData.latest_position.lng];
                vesselMarker.setLatLng(pos);
                vesselMarker.setPopupContent(
                    `<strong>{{ $vesselName }}</strong><br>Lat: ${pos[0].toFixed(5)}, Lng: ${pos[1].toFixed(5)}<br><small>Update: ${voyageData.latest_position.recorded_at}</small>`
                );
                if (voyageData.trail && voyageData.trail.length > 0) {
                    actualPolyline.setLatLngs(voyageData.trail);
                }
                statusEl.textContent = `Koordinat Terkini: ${pos[0].toFixed(5)}, ${pos[1].toFixed(5)} (Update: ${voyageData.latest_position.recorded_at})`;
            }
        } catch (err) {
            console.error('Polling error:', err);
        }
    }

    if (apiUrl) {
        setInterval(refreshPosition, 4000);
    }

    // Tombol Simulasi Gerak Kapal
    const simBtn = document.getElementById('{{ $mapId }}-sim-btn');
    const simUrl = @json($simulateUrl);
    if (simBtn && simUrl) {
        simBtn.addEventListener('click', async function () {
            simBtn.disabled = true;
            simBtn.textContent = 'Menggerakkan kapal...';
            try {
                const res = await fetch(simUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                if (res.ok) {
                    await refreshPosition();
                }
            } finally {
                simBtn.disabled = false;
                simBtn.textContent = 'Simulasikan Gerak Kapal (+1 Step)';
            }
        });
    }
});
</script>
