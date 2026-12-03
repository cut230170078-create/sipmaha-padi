@extends('layouts.app')
@section('title', 'Edit Laporan #' . $laporan->id)
@section('page-title', 'Edit Laporan Serangan')
@push('head-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush
@push('styles')
<style>#mapPicker{height:260px;border-radius:10px;}.required-mark{color:#c0392b;}</style>
@endpush
@section('content')
<div class="d-flex align-items-center gap-2 mb-3">
    <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-bold">Edit Laporan #{{ $laporan->id }}</h5>
</div>
<form method="POST" action="{{ route('laporan.update', $laporan) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Kecamatan</label>
                <select class="form-select" id="kecamatanSelect">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($desaList->unique('kecamatan_id')->sortBy('kecamatan.nama') as $d)
                        @if($d->kecamatan)
                        <option value="{{ $d->kecamatan->id }}" {{ $laporan->desa->kecamatan_id == $d->kecamatan->id ? 'selected' : '' }}>{{ $d->kecamatan->nama }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Desa / Gampong <span class="required-mark">*</span></label>
                <select name="desa_id" id="desaSelect" class="form-select" required>
                    @foreach($desaList as $d)
                    <option value="{{ $d->id }}" {{ $laporan->desa_id == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis Hama <span class="required-mark">*</span></label>
                <select name="jenis_hama_id" class="form-select" required>
                    @foreach($hamaList as $h)<option value="{{ $h->id }}" {{ $laporan->jenis_hama_id==$h->id?'selected':'' }}>{{ $h->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Musim Tanam <span class="required-mark">*</span></label>
                <select name="musim_tanam_id" class="form-select" required>
                    @foreach($musimList as $m)<option value="{{ $m->id }}" {{ $laporan->musim_tanam_id==$m->id?'selected':'' }}>{{ $m->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Laporan <span class="required-mark">*</span></label>
                <input type="date" name="tanggal_laporan" value="{{ $laporan->tanggal_laporan->format('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Luas Serangan (Ha) <span class="required-mark">*</span></label>
                <input type="number" step="0.01" name="luas_serangan" value="{{ $laporan->luas_serangan }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fase Tanam <span class="required-mark">*</span></label>
                <select name="fase_tanam" class="form-select" required>
                    @foreach(['Semai','Vegetatif Awal','Vegetatif','Vegetatif Akhir','Primordial','Pembungaan','Pengisian Bulir','Masak Susu','Masak Penuh'] as $fase)
                    <option value="{{ $fase }}" {{ $laporan->fase_tanam==$fase?'selected':'' }}>{{ $fase }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Tingkat Keparahan <span class="required-mark">*</span></label>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach(['ringan'=>'success','sedang'=>'warning','berat'=>'danger','puso'=>'dark'] as $val=>$color)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tingkat_keparahan" id="kep_{{ $val }}" value="{{ $val }}" {{ $laporan->tingkat_keparahan==$val?'checked':'' }} required>
                        <label class="form-check-label" for="kep_{{ $val }}"><span class="badge bg-{{ $color }}">{{ ucfirst($val) }}</span></label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Latitude</label>
                <input type="number" step="any" name="latitude" id="latInput" value="{{ $laporan->latitude }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Longitude</label>
                <input type="number" step="any" name="longitude" id="lngInput" value="{{ $laporan->longitude }}" class="form-control">
            </div>
            <div class="col-12">
                <div id="mapPicker"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Foto Baru (opsional)</label>
                <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewFoto(this)">
                @if($laporan->foto)
                <img src="{{ Storage::url($laporan->foto) }}" class="mt-2 rounded" style="max-height:120px;">
                @endif
                <img id="fotoPreview" src="" class="mt-2 rounded d-none" style="max-height:120px;">
            </div>
            <div class="col-md-6">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" rows="4" class="form-control">{{ $laporan->catatan }}</textarea>
            </div>
        </div>
    </div>
</div>
<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
</div>
</form>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const lat0 = {{ $laporan->latitude ?? 5.1641 }}, lng0 = {{ $laporan->longitude ?? 97.0874 }};
const map = L.map('mapPicker').setView([lat0, lng0], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution:'© OpenStreetMap'}).addTo(map);
let marker = L.marker([lat0, lng0], {draggable: true}).addTo(map);
marker.on('dragend', e => {
    const p = e.target.getLatLng();
    document.getElementById('latInput').value = p.lat.toFixed(7);
    document.getElementById('lngInput').value = p.lng.toFixed(7);
});
map.on('click', e => {
    marker.setLatLng(e.latlng);
    document.getElementById('latInput').value = e.latlng.lat.toFixed(7);
    document.getElementById('lngInput').value = e.latlng.lng.toFixed(7);
});
document.getElementById('kecamatanSelect').addEventListener('change', function() {
    const kecId = this.value;
    const desaSel = document.getElementById('desaSelect');
    if (!kecId) return;
    fetch(`/api/desa-by-kecamatan/${kecId}`).then(r=>r.json()).then(data => {
        desaSel.innerHTML = '<option value="">-- Pilih Desa --</option>';
        data.forEach(d => desaSel.insertAdjacentHTML('beforeend', `<option value="${d.id}">${d.nama}</option>`));
    });
});
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    if (input.files[0]) { const r=new FileReader(); r.onload=e=>{preview.src=e.target.result;preview.classList.remove('d-none')}; r.readAsDataURL(input.files[0]); }
}
</script>
@endpush
