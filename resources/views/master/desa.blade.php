@extends('layouts.app')
@section('title', 'Data Desa')
@section('page-title', 'Data Master — Desa / Gampong')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Desa</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.desa.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Kecamatan *</label>
                        <select name="kecamatan_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            @foreach($kecamatanList as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label form-label-sm">Nama Desa *</label>
                        <input type="text" name="nama" class="form-control form-control-sm" required placeholder="Nama desa/gampong">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-house-door me-2"></i>Daftar Desa/Gampong</span>
                <form method="GET" class="d-flex gap-2">
                    <select name="kecamatan_id" class="form-select form-select-sm" style="width:180px;" onchange="this.form.submit()">
                        <option value="">Semua Kecamatan</option>
                        @foreach($kecamatanList as $k)<option value="{{ $k->id }}" {{ request('kecamatan_id')==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>#</th><th>Nama Desa</th><th>Kecamatan</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $d)
                        <tr>
                            <td class="text-muted">{{ $data->firstItem() + $i }}</td>
                            <td style="font-size:.85rem;">{{ $d->nama }}</td>
                            <td style="font-size:.83rem;">{{ $d->kecamatan->nama ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary py-0 px-2"
                                    data-bs-toggle="modal" data-bs-target="#editDesa{{ $d->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('master.desa.destroy', $d) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus desa {{ $d->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data desa</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($data->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center py-2">{{ $data->links() }}</div>
            @endif
        </div>
    </div>
</div>

@foreach($data as $d)
<div class="modal fade" id="editDesa{{ $d->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST" action="{{ route('master.desa.update', $d) }}">
                @csrf @method('PUT')
                <div class="modal-header py-2"><h6 class="modal-title">Edit Desa</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Kecamatan</label>
                        <select name="kecamatan_id" class="form-select form-select-sm" required>
                            @foreach($kecamatanList as $k)<option value="{{ $k->id }}" {{ $d->kecamatan_id==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label form-label-sm">Nama Desa</label>
                        <input type="text" name="nama" value="{{ $d->nama }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
