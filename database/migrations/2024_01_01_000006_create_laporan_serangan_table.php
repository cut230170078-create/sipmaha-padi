<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_serangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('desa_id')->constrained('desa')->onDelete('cascade');
            $table->foreignId('jenis_hama_id')->constrained('jenis_hama')->onDelete('cascade');
            $table->foreignId('musim_tanam_id')->constrained('musim_tanam')->onDelete('cascade');
            $table->date('tanggal_laporan');
            $table->decimal('luas_serangan', 10, 2)->comment('hektare');
            $table->enum('tingkat_keparahan', ['ringan', 'sedang', 'berat', 'puso']);
            $table->string('fase_tanam', 50)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('foto', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'revisi', 'ditangani', 'selesai'])->default('menunggu');
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_serangan');
    }
};
