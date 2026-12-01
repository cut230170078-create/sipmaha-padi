<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('ibukota_kecamatan', 100)->nullable();
            $table->decimal('luas_km2', 8, 2)->nullable();
            $table->decimal('persen_luas_kabupaten', 5, 2)->nullable();
            $table->integer('jumlah_desa')->default(0);
            $table->integer('penduduk_2023')->nullable();
            $table->integer('kepadatan_per_km2')->nullable();
            $table->decimal('rasio_jenis_kelamin', 6, 2)->nullable();
            $table->integer('tinggi_mdpl')->nullable();
            $table->integer('jarak_ke_ibukota_kab_km')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatan');
    }
};
