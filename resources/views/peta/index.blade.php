@extends('layouts.app')
@section('title', 'Peta Sebaran Serangan')
@section('page-title', 'Peta Sebaran Serangan Hama')
@push('head-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
@endpush
@push('styles')
<style>
#mainMap { height: calc(100vh - 220px); min-height: 480px; border-radius: 12px; }
.map-legend { background: #fff; padding: .75rem 1rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.15); font-size: .8rem; }
.legend-dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
.info-popup .popup-title { font-weight: 600; font-size: .9rem; margin-bottom: .4rem; }
.info-popup .popup-row { font-size: .78rem; margin: .1rem 0; }
</style>
@endpush

@section('content')
{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form id="petaFilterForm" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Jenis Hama</label>
                <select name="jenis_hama_id" id="f_hama" class="form-select form-select-sm">
                    <option value="">Semua Hama</option>
                    @foreach($hamaList as $h)<option value="{{ $h->id }}">{{ $h->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Status</label>
                <select name="status" id="f_status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['menunggu','diterima','ditolak','revisi','ditangani','selesai'] as $s)
                    <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Musim Tanam</label>
                <select name="musim_tanam_id" id="f_musim" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($musimList as $m)<option value="{{ $m->id }}">{{ $m->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary btn-sm px-3" onclick="loadMarkers()">
                    <i class="bi bi-funnel me-1"></i>Terapkan
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetFilter()">Reset</button>
            </div>
            <div class="col-auto ms-auto">
                <span id="markerCount" class="badge bg-success" style="font-size:.8rem;"></span>
            </div>
        </form>
    </div>
</div>

{{-- Map --}}
<div class="card">
    <div class="card-body p-2">
        <div id="mainMap"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
const map = L.map('mainMap').setView([5.05, 97.25], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors', maxZoom: 19
}).addTo(map);

// Color by keparahan
const keparahanColor = { ringan: '#28a745', sedang: '#ffc107', berat: '#dc3545', puso: '#343a40' };
const statusColor = { menunggu: '#ffc107', diterima: '#28a745', ditolak: '#dc3545', revisi: '#17a2b8', ditangani: '#007bff', selesai: '#6c757d' };

let markerCluster = L.markerClusterGroup({ maxClusterRadius: 50 }).addTo(map);

function createIcon(color, size = 16) {
    return L.divIcon({
        html: `<div style="width:${size}px;height:${size}px;border-radius:50%;background:${color};border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.4);"></div>`,
        className: '', iconSize: [size, size], iconAnchor: [size/2, size/2]
    });
}

function loadMarkers() {
    const hama = document.getElementById('f_hama').value;
    const status = document.getElementById('f_status').value;
    const musim = document.getElementById('f_musim').value;
    let url = '/peta/data?';
    if (hama) url += `jenis_hama_id=${hama}&`;
    if (status) url += `status=${status}&`;
    if (musim) url += `musim_tanam_id=${musim}&`;

    fetch(url)
        .then(r => r.json())
        .then(data => {
            markerCluster.clearLayers();
            document.getElementById('markerCount').textContent = `${data.length} titik`;

            data.forEach(d => {
                const color = keparahanColor[d.keparahan] || '#6c757d';
                const size = d.keparahan === 'puso' ? 22 : d.keparahan === 'berat' ? 18 : 14;
                const m = L.marker([d.lat, d.lng], { icon: createIcon(color, size) });
                m.bindPopup(`
                    <div class="info-popup">
                        <div class="popup-title">${d.hama}</div>
                        <div class="popup-row"><b>Lokasi:</b> ${d.desa}, ${d.kecamatan}</div>
                        <div class="popup-row"><b>Luas:</b> ${d.luas} Ha</div>
                        <div class="popup-row"><b>Keparahan:</b> <span style="color:${color};font-weight:600;">${d.keparahan}</span></div>
                        <div class="popup-row"><b>Status:</b> ${d.status_label}</div>
                        <div class="popup-row"><b>Tanggal:</b> ${d.tanggal}</div>
                        <a href="${d.url}" class="btn btn-primary btn-sm mt-2 w-100">Detail Laporan</a>
                    </div>
                `, { maxWidth: 240 });
                markerCluster.addLayer(m);
            });
        });
}

function resetFilter() {
    ['f_hama','f_status','f_musim'].forEach(id => document.getElementById(id).value = '');
    loadMarkers();
}

// Legend
const legend = L.control({ position: 'bottomright' });
legend.onAdd = () => {
    const div = L.DomUtil.create('div', 'map-legend');
    div.innerHTML = `
        <strong class="d-block mb-2">Tingkat Keparahan</strong>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="legend-dot" style="background:#28a745"></span> Ringan</div>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="legend-dot" style="background:#ffc107"></span> Sedang</div>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="legend-dot" style="background:#dc3545"></span> Berat</div>
        <div class="d-flex align-items-center gap-2"><span class="legend-dot" style="background:#343a40"></span> Puso</div>
    `;
    return div;
};
legend.addTo(map);

loadMarkers();
</script>
@endpush
