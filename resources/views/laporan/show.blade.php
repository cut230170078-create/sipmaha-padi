@extends('layouts.app')

@section('title', 'Detail Laporan #' . $laporan->id)
@section('page-title', 'Detail Laporan Serangan')

@push('head-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@section('content')
<div class="d-flex align-items-center gap-2 mb-3">
    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-bold">Detail Laporan #{{ $laporan->id }}</h5>
    <span class="badge bg-{{ $laporan->status_badge }} ms-1">{{ $laporan->status_label }}</span>
    <div class="ms-auto d-flex gap-2">
        @if(in_array($laporan->status, ['menunggu','revisi']) && (auth()->user()->isAdmin() || $laporan->user_id === auth()->id()))
        <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        @endif
        @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('laporan.destroy', $laporan) }}"
              onsubmit="return confirm('Hapus laporan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
        @endif
    </div>
</div>

<div class="row g-3">
    {{-- Kolom Kiri --}}
    <div class="col-lg-7">
        {{-- Info Utama --}}
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Serangan</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                    <tr><th class="text-muted fw-normal" style="width:40%;">Pelapor</th><td>{{ $laporan->user->nama ?? '-' }} <span class="badge bg-secondary" style="font-size:.68rem;">{{ $laporan->user->role_label ?? '' }}</span></td></tr>
                    <tr><th class="text-muted fw-normal">Tanggal Laporan</th><td>{{ $laporan->tanggal_laporan->translatedFormat('d F Y') }}</td></tr>
                    <tr><th class="text-muted fw-normal">Kecamatan</th><td>{{ $laporan->desa->kecamatan->nama ?? '-' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Desa / Gampong</th><td>{{ $laporan->desa->nama ?? '-' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Jenis Hama</th><td><strong>{{ $laporan->jenisHama->nama ?? '-' }}</strong></td></tr>
                    <tr><th class="text-muted fw-normal">Musim Tanam</th><td>{{ $laporan->musimTanam->nama ?? '-' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Luas Serangan</th><td><strong>{{ number_format($laporan->luas_serangan, 2) }} Ha</strong></td></tr>
                    <tr><th class="text-muted fw-normal">Tingkat Keparahan</th>
                        <td><span class="badge bg-{{ $laporan->keparahan_badge }}">{{ ucfirst($laporan->tingkat_keparahan) }}</span></td></tr>
                    <tr><th class="text-muted fw-normal">Fase Tanam</th><td>{{ $laporan->fase_tanam ?? '-' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Koordinat</th>
                        <td>{{ $laporan->latitude ? $laporan->latitude . ', ' . $laporan->longitude : 'Tidak dicatat' }}</td></tr>
                    </tbody>
                </table>
                @if($laporan->catatan)
                <div class="mt-2 p-2 bg-light rounded" style="font-size:.83rem;">
                    <strong>Catatan:</strong> {{ $laporan->catatan }}
                </div>
                @endif
            </div>
        </div>

        {{-- Rekomendasi Hama --}}
        @if($laporan->jenisHama?->rekomendasi)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-lightbulb me-2 text-warning"></i>Rekomendasi Pengendalian</div>
            <div class="card-body" style="font-size:.85rem;">{{ $laporan->jenisHama->rekomendasi }}</div>
        </div>
        @endif

        {{-- Verifikasi --}}
        @if(auth()->user()->canVerify() && $laporan->status === 'menunggu')
        <div class="card mb-3 border-warning">
            <div class="card-header bg-warning bg-opacity-10">
                <i class="bi bi-clipboard-check me-2 text-warning"></i>Verifikasi Laporan
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('laporan.verifikasi', $laporan) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label form-label-sm fw-600">Keputusan</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach(['diterima'=>['success','Terima'],'ditolak'=>['danger','Tolak'],'revisi'=>['warning','Minta Revisi']] as $val=>[$color,$label])
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="ver_{{ $val }}" value="{{ $val }}" required>
                                <label class="form-check-label" for="ver_{{ $val }}">
                                    <span class="badge bg-{{ $color }}">{{ $label }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label form-label-sm fw-600">Catatan Verifikasi</label>
                        <textarea name="catatan_verifikasi" rows="2" class="form-control form-control-sm"
                            placeholder="Catatan opsional..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Simpan Keputusan</button>
                </form>
            </div>
        </div>
        @endif

        {{-- Riwayat Verifikasi --}}
        @if($laporan->verifikator)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-shield-check me-2 text-success"></i>Riwayat Verifikasi</div>
            <div class="card-body" style="font-size:.84rem;">
                <div><strong>Verifikator:</strong> {{ $laporan->verifikator->nama }} ({{ $laporan->verifikator->role_label }})</div>
                <div class="mt-1"><strong>Status:</strong> <span class="badge bg-{{ $laporan->status_badge }}">{{ $laporan->status_label }}</span></div>
                @if($laporan->catatan_verifikasi)
                <div class="mt-1"><strong>Catatan:</strong> {{ $laporan->catatan_verifikasi }}</div>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- Kolom Kanan --}}
    <div class="col-lg-5">
        {{-- Foto --}}
        @if($laporan->foto)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-image me-2"></i>Foto Serangan</div>
            <div class="card-body p-2">
                <a href="{{ Storage::url($laporan->foto) }}" target="_blank">
                    <img src="{{ Storage::url($laporan->foto) }}" alt="Foto Serangan"
                         class="img-fluid rounded w-100" style="max-height:280px;object-fit:cover;">
                </a>
            </div>
        </div>
        @endif

        {{-- Peta --}}
        @if($laporan->latitude && $laporan->longitude)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-geo-alt me-2 text-danger"></i>Lokasi di Peta</div>
            <div class="card-body p-0">
                <div id="detailMap" style="height:220px;border-radius:0 0 12px 12px;"></div>
            </div>
        </div>
        @endif

        {{-- Pengendalian --}}
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-tools me-2 text-info"></i>Catatan Pengendalian</span>
                <span class="badge bg-secondary">{{ $laporan->pengendalian->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($laporan->pengendalian as $p)
                <div class="p-3 border-bottom" style="font-size:.83rem;">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $p->tindakan }}</strong>
                        <span class="text-muted">{{ $p->tanggal->format('d/m/Y') }}</span>
                    </div>
                    <div class="text-muted mt-1">Oleh: {{ $p->user->nama ?? '-' }}</div>
                    @if($p->luas_ditangani)<div>Luas ditangani: <strong>{{ number_format($p->luas_ditangani,2) }} Ha</strong></div>@endif
                    @if($p->keterangan)<div class="text-muted">{{ $p->keterangan }}</div>@endif
                </div>
                @empty
                <div class="text-center text-muted py-3" style="font-size:.82rem;">
                    <i class="bi bi-tools d-block fs-4 mb-1"></i>Belum ada pengendalian
                </div>
                @endforelse
            </div>

            @if(auth()->user()->canVerify() && in_array($laporan->status, ['diterima','ditangani']))
            <div class="card-footer bg-white">
                <div class="fw-600 mb-2" style="font-size:.82rem;font-weight:600;">Tambah Catatan Pengendalian</div>
                <form method="POST" action="{{ route('laporan.pengendalian.store', $laporan) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <input type="number" step="0.01" name="luas_ditangani" class="form-control form-control-sm" placeholder="Luas (Ha)">
                        </div>
                        <div class="col-12">
                            <input type="text" name="tindakan" class="form-control form-control-sm" required
                                   placeholder="Contoh: Semprot insektisida, Gropyokan...">
                        </div>
                        <div class="col-12">
                            <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Keterangan tambahan..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-info text-white w-100">
                                <i class="bi bi-plus me-1"></i>Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endif
        </div>

        {{-- Mark selesai --}}
        @if(auth()->user()->canVerify() && $laporan->status === 'ditangani')
        <form method="POST" action="{{ route('laporan.verifikasi', $laporan) }}">
            @csrf
            <input type="hidden" name="status" value="selesai">
            <button type="submit" class="btn btn-success w-100 mb-3" onclick="return confirm('Tandai laporan ini sebagai Selesai?')">
                <i class="bi bi-check2-all me-1"></i>Tandai Selesai
            </button>
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@if($laporan->latitude && $laporan->longitude)
<script>
const map = L.map('detailMap').setView([{{ $laporan->latitude }}, {{ $laporan->longitude }}], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);
L.marker([{{ $laporan->latitude }}, {{ $laporan->longitude }}])
    .addTo(map)
    .bindPopup('<strong>{{ addslashes($laporan->jenisHama->nama ?? "") }}</strong><br>{{ addslashes($laporan->desa->nama ?? "") }}, {{ addslashes($laporan->desa->kecamatan->nama ?? "") }}')
    .openPopup();
</script>
@endif
@endpush
