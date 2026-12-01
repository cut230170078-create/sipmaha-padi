<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama', 'email', 'password', 'no_hp', 'role', 'kecamatan_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(LaporanSerangan::class, 'user_id');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(LaporanSerangan::class, 'verifikator_id');
    }

    public function pengendalian(): HasMany
    {
        return $this->hasMany(Pengendalian::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isPetani(): bool
    {
        return $this->role === 'petani';
    }

    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan';
    }

    public function canVerify(): bool
    {
        return in_array($this->role, ['petugas', 'admin']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'petani' => 'Petani',
            'petugas' => 'Petugas (PPL/POPT)',
            'admin' => 'Admin Dinas',
            'pimpinan' => 'Pimpinan',
            default => 'Tidak Diketahui',
        };
    }
}
