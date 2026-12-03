@extends('layouts.app')

@section('title', 'Daftar Laporan Serangan')
@section('page-title', 'Daftar Laporan Serangan')

@section('content')

{{-- Filter Bar --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Kecamatan</label>
                <select name="kecamatan_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($kecamatanList as $k)
                        <option value="{{ $k->id }}" {{ request('kecamatan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Jenis Hama</label>
                <select name="jenis_hama_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($hamaList as $h)
                        <option value="{{ $h->id }}" {{ request('jenis_hama_id') == $h->id ? 'selected' : '' }}>{{ $h->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach(['menunggu','diterima','ditolak','revisi','ditangani','selesai'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Musim Tanam</label>
                <select name="musim_tanam_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($musimList as $m)
                        <option value="{{ $m->id }}" {{ request('musim_tanam_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-2">
                <label class="form-label form-label-sm mb-1">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-sm-6 col-md-4 col-lg-2">
                <label class="form-label form-label-sm mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-auto d-flex gap-2 align-items-end">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Header + Action --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="text-muted" style="font-size:.83rem;">
        Menampilkan <strong>{{ $laporan->count() }}</strong> dari <strong>{{ $laporan->total() }}</strong> laporan
    </div>
    @if(!auth()->user()->isPimpinan())
    <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Buat Laporan
    </a>
    @endif
</div>

{{-- Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kecamatan / Desa</th>
                    <th>Jenis Hama</th>
                    <th>Luas (Ha)</th>
                    <th>Keparahan</th>
                    <th>Status</th>
                    <th style="width:80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $i => $l)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $laporan->firstItem() + $i }}</td>
                    <td style="font-size:.83rem;white-space:nowrap;">{{ $l->tanggal_laporan->format('d/m/Y') }}</td>
                    <td style="font-size:.83rem;">{{ $l->user->nama ?? '-' }}</td>
                    <td style="font-size:.83rem;">
                        <div class="fw-600">{{ $l->desa->kecamatan->nama ?? '-' }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $l->desa->nama ?? '-' }}</div>
                    </td>
                    <td style="font-size:.83rem;">{{ $l->jenisHama->nama ?? '-' }}</td>
                    <td style="font-size:.83rem;font-weight:600;">{{ number_format($l->luas_serangan,2) }}</td>
                    <td>
                        <span class="badge bg-{{ $l->keparahan_badge }}">{{ ucfirst($l->tingkat_keparahan) }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $l->status_badge }}">{{ $l->status_label }}</span>
                    </td>
                    <td>
                        <a href="{{ route('laporan.show', $l) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Tidak ada laporan yang sesuai filter
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($laporan->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-2">
        {{ $laporan->links() }}
    </div>
    @endif
</div>

@endsection
