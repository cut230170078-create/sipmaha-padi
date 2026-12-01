@extends('layouts.app')
@section('title', 'Data Musim Tanam')
@section('page-title', 'Data Master — Musim Tanam')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Musim Tanam</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.musim-tanam.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Nama Musim Tanam *</label>
                        <input type="text" name="nama" class="form-control form-control-sm" required placeholder="Cth: MT I 2025/2026">
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Tanggal Mulai *</label>
                        <input type="date" name="tanggal_mulai" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label form-label-sm">Tanggal Selesai *</label>
                        <input type="date" name="tanggal_selesai" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar3 me-2 text-primary"></i>Daftar Musim Tanam</div>
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>#</th><th>Nama</th><th>Mulai</th><th>Selesai</th><th>Durasi</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $m)
                        <tr>
                            <td class="text-muted">{{ $data->firstItem() + $i }}</td>
                            <td style="font-weight:600;font-size:.85rem;">{{ $m->nama }}</td>
                            <td style="font-size:.83rem;">{{ $m->tanggal_mulai->format('d/m/Y') }}</td>
                            <td style="font-size:.83rem;">{{ $m->tanggal_selesai->format('d/m/Y') }}</td>
                            <td style="font-size:.83rem;">{{ $m->tanggal_mulai->diffInDays($m->tanggal_selesai) }} hari</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary py-0 px-2"
                                    data-bs-toggle="modal" data-bs-target="#editMusim{{ $m->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('master.musim-tanam.destroy', $m) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus musim tanam ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data</td></tr>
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

@foreach($data as $m)
<div class="modal fade" id="editMusim{{ $m->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST" action="{{ route('master.musim-tanam.update', $m) }}">
                @csrf @method('PUT')
                <div class="modal-header py-2"><h6 class="modal-title">Edit Musim Tanam</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label form-label-sm">Nama</label><input type="text" name="nama" value="{{ $m->nama }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label form-label-sm">Mulai</label><input type="date" name="tanggal_mulai" value="{{ $m->tanggal_mulai->format('Y-m-d') }}" class="form-control form-control-sm" required></div>
                    <div><label class="form-label form-label-sm">Selesai</label><input type="date" name="tanggal_selesai" value="{{ $m->tanggal_selesai->format('Y-m-d') }}" class="form-control form-control-sm" required></div>
                </div>
                <div class="modal-footer py-2"><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
