@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row g-4 justify-content-center">
<div class="col-lg-8">

    {{-- Info Card --}}
    <div class="card mb-4">
        <div class="card-body text-center py-4">
            <div style="width:80px;height:80px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;margin:0 auto 1rem;">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ auth()->user()->nama }}</h5>
            <span class="badge bg-{{ match(auth()->user()->role){ 'admin'=>'danger','petugas'=>'primary','petani'=>'success','pimpinan'=>'warning text-dark',default=>'secondary' } }} mb-2">
                {{ auth()->user()->role_label }}
            </span>
            <div class="text-muted" style="font-size:.85rem;">{{ auth()->user()->email }}</div>
            @if(auth()->user()->kecamatan)
            <div class="text-muted mt-1" style="font-size:.82rem;">
                <i class="bi bi-geo-alt me-1"></i>Wilayah: {{ auth()->user()->kecamatan->nama }}
            </div>
            @endif
            <div class="row g-3 mt-3 justify-content-center">
                <div class="col-auto text-center">
                    <div class="fw-bold" style="font-size:1.4rem;color:var(--primary);">{{ auth()->user()->laporan->count() }}</div>
                    <div class="text-muted" style="font-size:.75rem;">Total Laporan</div>
                </div>
                @if(auth()->user()->canVerify())
                <div class="col-auto text-center">
                    <div class="fw-bold" style="font-size:1.4rem;color:#17a2b8;">{{ auth()->user()->verifikasi->count() }}</div>
                    <div class="text-muted" style="font-size:.75rem;">Diverifikasi</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Edit Profil --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-gear me-2 text-primary"></i>Edit Informasi Profil</div>
        <div class="card-body">
            <form method="POST" action="{{ route('profil.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}"
                               class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span style="color:red;">*</span></label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No HP / WhatsApp</label>
                        <input type="tel" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}"
                               class="form-control" placeholder="081234567890">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Peran</label>
                        <input type="text" value="{{ auth()->user()->role_label }}" class="form-control" disabled style="background:#f4f7f5;">
                        <div class="form-text">Peran hanya bisa diubah oleh Admin.</div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ganti Password --}}
    <div class="card">
        <div class="card-header"><i class="bi bi-shield-lock me-2 text-warning"></i>Ganti Password</div>
        <div class="card-body">
            <form method="POST" action="{{ route('profil.password') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Password Lama <span style="color:red;">*</span></label>
                        <input type="password" name="password_lama"
                               class="form-control @error('password_lama') is-invalid @enderror" required>
                        @error('password_lama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password Baru <span style="color:red;">*</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required minlength="8">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Konfirmasi Password Baru <span style="color:red;">*</span></label>
                        <input type="password" name="password_confirmation"
                               class="form-control" required minlength="8">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="bi bi-key me-1"></i>Ganti Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>
@endsection
