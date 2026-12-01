<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengendalian extends Model
{
    protected $table = 'pengendalian';

    protected $fillable = [
        'laporan_id', 'user_id', 'tanggal', 'tindakan', 'luas_ditangani', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'luas_ditangani' => 'decimal:2',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanSerangan::class, 'laporan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
