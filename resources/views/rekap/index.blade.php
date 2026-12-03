@extends('layouts.app')
@section('title', 'Rekap & Ekspor Laporan')
@section('page-title', 'Rekap & Ekspor Laporan')

@section('content')
{{-- Filter --}}
<div class="card mb-3">
    <div class="card-header"><i class="bi bi-funnel me-2"></i>Filter Rekap</div>
    <div class="card-body">
        <form method="GET" action="{{ route('rekap.index') }}" class="row g-2 align-items-end" id="rekapForm">
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Musim Tanam</label>
                <select name="musim_tanam_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($musimList as $m)<option value="{{ $m->id }}" {{ request('musim_tanam_id')==$m->id?'selected':'' }}>{{ $m->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Jenis Hama</label>
                <select name="jenis_hama_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($hamaList as $h)<option value="{{ $h->id }}" {{ request('jenis_hama_id')==$h->id?'selected':'' }}>{{ $h->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Kecamatan</label>
                <select name="kecamatan_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($kecamatanList as $k)<option value="{{ $k->id }}" {{ request('kecamatan_id')==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach(['menunggu','diterima','ditolak','revisi','ditangani','selesai'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2">
                <label class="form-label form-label-sm mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Tampilkan</button>
                <a href="{{ route('rekap.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center p-3">
            <div style="font-size:1.8rem;font-weight:700;color:var(--primary);">{{ $totalLaporan }}</div>
            <div class="text-muted" style="font-size:.8rem;">Total Laporan</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center p-3">
            <div style="font-size:1.8rem;font-weight:700;color:#e07b39;">{{ number_format($totalLuas, 2) }}</div>
            <div class="text-muted" style="font-size:.8rem;">Total Luas (Ha)</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center p-3">
            <div style="font-size:1.8rem;font-weight:700;color:#17a2b8;">{{ $perHama->count() }}</div>
            <div class="text-muted" style="font-size:.8rem;">Jenis Hama Tercatat</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card text-center p-3">
            <div style="font-size:1.8rem;font-weight:700;color:#28a745;">{{ ($perStatus['selesai'] ?? 0) }}</div>
            <div class="text-muted" style="font-size:.8rem;">Laporan Selesai</div>
        </div>
    </div>
</div>

{{-- Export & Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i class="bi bi-table me-2"></i>Data Laporan ({{ $totalLaporan }} rekaman)</span>
        <div class="d-flex gap-2">
            <a href="{{ route('rekap.pdf', request()->all()) }}" target="_blank"
               class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
            </a>
            <a href="{{ route('rekap.excel', request()->all()) }}"
               class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Ekspor CSV/Excel
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:35px;">#</th>
                    <th>Tanggal</th>
                    <th>Kecamatan</th>
                    <th>Desa</th>
                    <th>Jenis Hama</th>
                    <th>Luas (Ha)</th>
                    <th>Keparahan</th>
                    <th>Fase</th>
                    <th>Status</th>
                    <th>Musim</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $i => $l)
                <tr onclick="window.location='{{ route('laporan.show', $l) }}'" style="cursor:pointer;">
                    <td class="text-muted">{{ $i+1 }}</td>
                    <td style="white-space:nowrap;font-size:.82rem;">{{ $l->tanggal_laporan->format('d/m/Y') }}</td>
                    <td style="font-size:.82rem;">{{ $l->desa->kecamatan->nama ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ $l->desa->nama ?? '-' }}</td>
                    <td style="font-size:.82rem;font-weight:600;">{{ $l->jenisHama->nama ?? '-' }}</td>
                    <td style="font-size:.82rem;">{{ number_format($l->luas_serangan,2) }}</td>
                    <td><span class="badge bg-{{ $l->keparahan_badge }}" style="font-size:.7rem;">{{ ucfirst($l->tingkat_keparahan) }}</span></td>
                    <td style="font-size:.78rem;">{{ $l->fase_tanam ?? '-' }}</td>
                    <td><span class="badge bg-{{ $l->status_badge }}" style="font-size:.7rem;">{{ $l->status_label }}</span></td>
                    <td style="font-size:.78rem;">{{ $l->musimTanam->nama ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-1"></i>Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($totalLaporan > 0)
    <div class="card-footer bg-white" style="font-size:.82rem;">
        <div class="row g-2">
            <div class="col-md-6">
                <strong>Ringkasan per Hama:</strong>
                @foreach($perHama as $nama => $info)
                <span class="badge bg-light text-dark border me-1">{{ $nama }}: {{ $info['count'] }} laporan, {{ number_format($info['luas'],2) }} Ha</span>
                @endforeach
            </div>
            <div class="col-md-6">
                <strong>Ringkasan per Status:</strong>
                @foreach($perStatus as $status => $count)
                <span class="badge bg-secondary me-1">{{ ucfirst($status) }}: {{ $count }}</span>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
