@extends('layouts.app')

@section('title', 'Buat Laporan Serangan')
@section('page-title', 'Buat Laporan Serangan Hama')

@push('head-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('styles')
<style>
#mapPicker { height: 300px; border-radius: 10px; z-index: 1; }
.required-mark { color: #c0392b; }
.form-section-title {
    font-size: .8rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: var(--text-muted);
    border-bottom: 1px solid var(--card-border);
    padding-bottom: .5rem; margin-bottom: 1rem;
}
</style>
@endpush

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9 col-xl-8">

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-bold">Form Laporan Serangan Hama</h5>
</div>

<form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" id="laporanForm">
@csrf

<div class="card mb-3">
    <div class="card-body">
        <div class="form-section-title">Informasi Lokasi</div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Kecamatan <span class="required-mark">*</span></label>
                <select class="form-select" id="kecamatanSelect" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($kecamatanList as $k)
                        <option value="{{ $k->id }}" {{ old('kecamatan_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Desa / Gampong <span class="required-mark">*</span></label>
                <select name="desa_id" id="desaSelect" class="form-select @error('desa_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Desa --</option>
                    @foreach($desaList as $d)
                        <option value="{{ $d->id }}" {{ old('desa_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                    @endforeach
                </select>
                @error('desa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="form-section-title">Detail Serangan</div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Jenis Hama <span class="required-mark">*</span></label>
                <select name="jenis_hama_id" class="form-select @error('jenis_hama_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Hama --</option>
                    @foreach($hamaList as $h)
                        <option value="{{ $h->id }}" {{ old('jenis_hama_id') == $h->id ? 'selected' : '' }}>{{ $h->nama }}</option>
                    @endforeach
                </select>
                @error('jenis_hama_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Musim Tanam <span class="required-mark">*</span></label>
                <select name="musim_tanam_id" class="form-select @error('musim_tanam_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Musim Tanam --</option>
                    @foreach($musimList as $m)
                        <option value="{{ $m->id }}" {{ old('musim_tanam_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                @error('musim_tanam_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Laporan <span class="required-mark">*</span></label>
                <input type="date" name="tanggal_laporan" value="{{ old('tanggal_laporan', date('Y-m-d')) }}"
                       class="form-control @error('tanggal_laporan') is-invalid @enderror" required>
                @error('tanggal_laporan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Luas Serangan (Ha) <span class="required-mark">*</span></label>
                <input type="number" step="0.01" min="0.01" name="luas_serangan"
                       value="{{ old('luas_serangan') }}"
                       class="form-control @error('luas_serangan') is-invalid @enderror"
                       required placeholder="0.00">
                @error('luas_serangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Fase Tanam <span class="required-mark">*</span></label>
                <select name="fase_tanam" class="form-select @error('fase_tanam') is-invalid @enderror" required>
                    <option value="">-- Pilih --</option>
                    @foreach(['Semai','Vegetatif Awal','Vegetatif','Vegetatif Akhir','Primordial','Pembungaan','Pengisian Bulir','Masak Susu','Masak Penuh'] as $fase)
                        <option value="{{ $fase }}" {{ old('fase_tanam') == $fase ? 'selected' : '' }}>{{ $fase }}</option>
                    @endforeach
                </select>
                @error('fase_tanam')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Tingkat Keparahan <span class="required-mark">*</span></label>
                <div class="row g-2">
                    @foreach(['ringan'=>['success','Serangan ringan (<25% tanaman terserang)'],'sedang'=>['warning','Serangan sedang (25–50% tanaman terserang)'],'berat'=>['danger','Serangan berat (>50% tanaman terserang)'],'puso'=>['dark','Puso (gagal panen total)']] as $val => [$color, $desc])
                    <div class="col-sm-6 col-lg-3">
                        <input type="radio" class="btn-check" name="tingkat_keparahan" id="kep_{{ $val }}"
                               value="{{ $val }}" {{ old('tingkat_keparahan') == $val ? 'checked' : '' }} required>
                        <label class="btn btn-outline-{{ $color }} w-100 text-start py-2 px-3" for="kep_{{ $val }}" style="font-size:.83rem;">
                            <strong class="d-block text-capitalize">{{ $val }}</strong>
                            <small class="text-muted fw-normal">{{ $desc }}</small>
                        </label>
                    </div>
                    @endforeach
                </div>
                @error('tingkat_keparahan')<div class="text-danger mt-1" style="font-size:.82rem;">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="form-section-title">Titik Lokasi di Peta</div>
        <p class="text-muted mb-2" style="font-size:.82rem;">
            <i class="bi bi-info-circle me-1"></i>Klik pada peta untuk menentukan titik lokasi serangan. Anda juga bisa mengisi koordinat secara manual.
        </p>
        <div id="mapPicker" class="mb-3"></div>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label form-label-sm">Latitude</label>
                <input type="number" step="any" name="latitude" id="latInput"
                       value="{{ old('latitude') }}" class="form-control form-control-sm" placeholder="Contoh: 5.1641">
            </div>
            <div class="col-md-6">
                <label class="form-label form-label-sm">Longitude</label>
                <input type="number" step="any" name="longitude" id="lngInput"
                       value="{{ old('longitude') }}" class="form-control form-control-sm" placeholder="Contoh: 97.0874">
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="form-section-title">Dokumentasi & Catatan</div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Foto Serangan</label>
                <input type="file" name="foto" id="fotoInput" accept="image/jpg,image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror"
                       onchange="previewFoto(this)">
                <div class="form-text">Format: JPG, PNG, WebP. Maks 5 MB.</div>
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <img id="fotoPreview" src="" alt="" class="mt-2 rounded d-none" style="max-height:180px;max-width:100%;">
            </div>
            <div class="col-md-6">
                <label class="form-label">Catatan / Keterangan</label>
                <textarea name="catatan" rows="5" class="form-control" placeholder="Deskripsikan kondisi serangan, luas tanaman terdampak, dll.">{{ old('catatan') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-send me-1"></i>Kirim Laporan
    </button>
</div>

</form>
</div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Map picker
const defaultLat = 5.1641, defaultLng = 97.0874;
const map = L.map('mapPicker').setView([defaultLat, defaultLng], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap', maxZoom: 19
}).addTo(map);

let marker = null;
function setMarker(lat, lng) {
    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng], {draggable: true}).addTo(map);
    marker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        document.getElementById('latInput').value = pos.lat.toFixed(7);
        document.getElementById('lngInput').value = pos.lng.toFixed(7);
    });
    document.getElementById('latInput').value = lat.toFixed(7);
    document.getElementById('lngInput').value = lng.toFixed(7);
}

map.on('click', function(e) { setMarker(e.latlng.lat, e.latlng.lng); });

// Restore from old input
const oldLat = parseFloat('{{ old("latitude") }}');
const oldLng = parseFloat('{{ old("longitude") }}');
if (!isNaN(oldLat) && !isNaN(oldLng)) { setMarker(oldLat, oldLng); map.setView([oldLat, oldLng], 14); }

// Update marker when input changes
['latInput','lngInput'].forEach(id => {
    document.getElementById(id).addEventListener('change', function() {
        const lat = parseFloat(document.getElementById('latInput').value);
        const lng = parseFloat(document.getElementById('lngInput').value);
        if (!isNaN(lat) && !isNaN(lng)) { setMarker(lat, lng); map.setView([lat, lng], 14); }
    });
});

// Kecamatan → Desa cascade
document.getElementById('kecamatanSelect').addEventListener('change', function() {
    const kecId = this.value;
    const desaSel = document.getElementById('desaSelect');
    desaSel.innerHTML = '<option value="">-- Memuat... --</option>';
    if (!kecId) { desaSel.innerHTML = '<option value="">-- Pilih Desa --</option>'; return; }
    fetch(`/api/desa-by-kecamatan/${kecId}`)
        .then(r => r.json())
        .then(data => {
            desaSel.innerHTML = '<option value="">-- Pilih Desa --</option>';
            data.forEach(d => desaSel.insertAdjacentHTML('beforeend', `<option value="${d.id}">${d.nama}</option>`));
        });
});

// Foto preview
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('d-none'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
