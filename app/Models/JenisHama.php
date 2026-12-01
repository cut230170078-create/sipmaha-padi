<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisHama extends Model
{
    protected $table = 'jenis_hama';

    protected $fillable = ['nama', 'deskripsi', 'rekomendasi', 'ambang_batas'];

    public function laporanSerangan(): HasMany
    {
        return $this->hasMany(LaporanSerangan::class, 'jenis_hama_id');
    }
}
