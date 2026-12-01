<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';

    protected $fillable = [
        'nama', 'ibukota_kecamatan', 'luas_km2', 'persen_luas_kabupaten',
        'jumlah_desa', 'penduduk_2023', 'kepadatan_per_km2',
        'rasio_jenis_kelamin', 'tinggi_mdpl', 'jarak_ke_ibukota_kab_km',
    ];

    public function desa(): HasMany
    {
        return $this->hasMany(Desa::class, 'kecamatan_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'kecamatan_id');
    }
}
