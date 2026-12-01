<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MusimTanam extends Model
{
    protected $table = 'musim_tanam';

    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function laporanSerangan(): HasMany
    {
        return $this->hasMany(LaporanSerangan::class, 'musim_tanam_id');
    }
}
