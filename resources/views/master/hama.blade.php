@extends('layouts.app')
@section('title', 'Data Jenis Hama')
@section('page-title', 'Data Master — Jenis Hama')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Jenis Hama</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.hama.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Nama Hama *</label>
                        <input type="text" name="nama" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Rekomendasi Pengendalian</label>
                        <textarea name="rekomendasi" rows="3" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label form-label-sm">Ambang Batas (Ha)</label>
                        <input type="number" step="0.01" name="ambang_batas" class="form-control form-control-sm" placeholder="0.00">
                        <div class="form-text">Luas serangan pemicu peringatan dini</div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-bug me-2 text-danger"></i>Daftar Jenis Hama ({{ $data->total() }})</div>
            @foreach($data as $h)
            <div class="border-bottom p-3">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2">
                            <strong>{{ $h->nama }}</strong>
                            @if($h->ambang_batas)
                            <span class="badge bg-warning text-dark" style="font-size:.7rem;">Ambang: {{ number_format($h->ambang_batas,2) }} Ha</span>
                            @endif
                        </div>
                        @if($h->deskripsi)
                        <p class="text-muted mb-1 mt-1" style="font-size:.8rem;">{{ Str::limit($h->deskripsi, 150) }}</p>
                        @endif
                        @if($h->rekomendasi)
                        <div style="font-size:.78rem;color:#1a6b3a;"><i class="bi bi-lightbulb me-1"></i>{{ Str::limit($h->rekomendasi, 100) }}</div>
                        @endif
                    </div>
                    <div class="d-flex gap-1 ms-2 flex-shrink-0">
                        <button class="btn btn-sm btn-outline-primary py-0 px-2"
                            data-bs-toggle="modal" data-bs-target="#editHama{{ $h->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('master.hama.destroy', $h) }}" class="d-inline"
                              onsubmit="return confirm('Hapus hama {{ $h->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
            @if($data->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center py-2">{{ $data->links() }}</div>
            @endif
        </div>
    </div>
</div>

@foreach($data as $h)
<div class="modal fade" id="editHama{{ $h->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('master.hama.update', $h) }}">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title">Edit: {{ $h->nama }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label form-label-sm">Nama *</label><input type="text" name="nama" value="{{ $h->nama }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label form-label-sm">Deskripsi</label><textarea name="deskripsi" rows="3" class="form-control form-control-sm">{{ $h->deskripsi }}</textarea></div>
                    <div class="mb-2"><label class="form-label form-label-sm">Rekomendasi</label><textarea name="rekomendasi" rows="3" class="form-control form-control-sm">{{ $h->rekomendasi }}</textarea></div>
                    <div class="mb-2"><label class="form-label form-label-sm">Ambang Batas (Ha)</label><input type="number" step="0.01" name="ambang_batas" value="{{ $h->ambang_batas }}" class="form-control form-control-sm"></div>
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
