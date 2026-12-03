<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanSerangan extends Model
{
    protected $table = 'laporan_serangan';

    protected $fillable = [
        'user_id', 'desa_id', 'jenis_hama_id', 'musim_tanam_id',
        'tanggal_laporan', 'luas_serangan', 'tingkat_keparahan',
        'fase_tanam', 'latitude', 'longitude', 'foto', 'catatan',
        'status', 'verifikator_id', 'catatan_verifikasi',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'luas_serangan' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'desa_id');
    }

    public function jenisHama(): BelongsTo
    {
        return $this->belongsTo(JenisHama::class, 'jenis_hama_id');
    }

    public function musimTanam(): BelongsTo
    {
        return $this->belongsTo(MusimTanam::class, 'musim_tanam_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function pengendalian(): HasMany
    {
        return $this->hasMany(Pengendalian::class, 'laporan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu'  => 'Menunggu Verifikasi',
            'diterima'  => 'Diterima',
            'ditolak'   => 'Ditolak',
            'revisi'    => 'Perlu Revisi',
            'ditangani' => 'Ditangani',
            'selesai'   => 'Selesai',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu'  => 'warning',
            'diterima'  => 'success',
            'ditolak'   => 'danger',
            'revisi'    => 'info',
            'ditangani' => 'primary',
            'selesai'   => 'secondary',
            default     => 'light',
        };
    }

    public function getKeparahanBadgeAttribute(): string
    {
        return match($this->tingkat_keparahan) {
            'ringan' => 'success',
            'sedang' => 'warning',
            'berat'  => 'danger',
            'puso'   => 'dark',
            default  => 'secondary',
        };
    }
}
