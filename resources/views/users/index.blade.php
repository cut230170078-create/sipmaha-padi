@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <select name="role" class="form-select form-select-sm" style="width:150px;">
            <option value="">Semua Peran</option>
            @foreach(['petani','petugas','admin','pimpinan'] as $r)
            <option value="{{ $r }}" {{ request('role')==$r?'selected':'' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/email..." value="{{ request('search') }}" style="width:200px;">
        <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
    </form>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Peran</th>
                    <th>Wilayah Tugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td class="text-muted">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                {{ strtoupper(substr($u->nama, 0, 1)) }}
                            </div>
                            <span style="font-size:.88rem;">{{ $u->nama }}</span>
                        </div>
                    </td>
                    <td style="font-size:.83rem;">{{ $u->email }}</td>
                    <td style="font-size:.83rem;">{{ $u->no_hp ?? '-' }}</td>
                    <td>
                        @php
                            $badgeClass = match($u->role) { 'admin'=>'danger', 'petugas'=>'primary', 'petani'=>'success', 'pimpinan'=>'warning text-dark', default=>'secondary' };
                        @endphp
                        <span class="badge bg-{{ $badgeClass }}">{{ $u->role_label }}</span>
                    </td>
                    <td style="font-size:.83rem;">{{ $u->kecamatan->nama ?? '—' }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary py-0 px-2"
                            data-bs-toggle="modal" data-bs-target="#modalEdit{{ $u->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline"
                              onsubmit="return confirm('Hapus pengguna {{ $u->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-people fs-3 d-block mb-1"></i>Tidak ada pengguna</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-2">{{ $users->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Nama Lengkap *</label>
                            <input type="text" name="nama" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Email *</label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Password *</label>
                            <input type="password" name="password" class="form-control form-control-sm" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">No HP</label>
                            <input type="tel" name="no_hp" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Peran *</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="petani">Petani</option>
                                <option value="petugas">Petugas (PPL/POPT)</option>
                                <option value="admin">Admin Dinas</option>
                                <option value="pimpinan">Pimpinan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Wilayah Tugas (Kecamatan)</label>
                            <select name="kecamatan_id" class="form-select form-select-sm">
                                <option value="">— Tidak ada —</option>
                                @foreach($kecamatanList as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modals --}}
@foreach($users as $u)
<div class="modal fade" id="modalEdit{{ $u->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.update', $u) }}">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pengguna: {{ $u->nama }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Nama Lengkap *</label>
                            <input type="text" name="nama" value="{{ $u->nama }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Email *</label>
                            <input type="email" name="email" value="{{ $u->email }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Password Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">No HP</label>
                            <input type="tel" name="no_hp" value="{{ $u->no_hp }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Peran *</label>
                            <select name="role" class="form-select form-select-sm" required>
                                @foreach(['petani'=>'Petani','petugas'=>'Petugas (PPL/POPT)','admin'=>'Admin Dinas','pimpinan'=>'Pimpinan'] as $val=>$label)
                                <option value="{{ $val }}" {{ $u->role==$val?'selected':'' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm">Wilayah Tugas (Kecamatan)</label>
                            <select name="kecamatan_id" class="form-select form-select-sm">
                                <option value="">— Tidak ada —</option>
                                @foreach($kecamatanList as $k)<option value="{{ $k->id }}" {{ $u->kecamatan_id==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
