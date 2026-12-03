<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LaporanSerangan;
use App\Models\Desa;
use App\Models\JenisHama;
use App\Models\MusimTanam;
use App\Models\User;

class LaporanSeranganSeeder extends Seeder
{
    public function run(): void
    {
        $petaniIds = User::where('role', 'petani')->pluck('id')->toArray();
        $petugasIds = User::where('role', 'petugas')->pluck('id')->toArray();
        $desaIds = Desa::pluck('id')->toArray();
        $hamaIds = JenisHama::pluck('id')->toArray();
        $musimId = MusimTanam::latest()->first()?->id ?? 1;
        $verifikatorId = $petugasIds[0] ?? null;

        $sampleData = [
            [
                'user_id' => $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[0] ?? 1,
                'jenis_hama_id' => $hamaIds[0] ?? 1,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(5)->format('Y-m-d'),
                'luas_serangan' => 3.50,
                'tingkat_keparahan' => 'sedang',
                'fase_tanam' => 'Vegetatif',
                'latitude' => 5.1641,
                'longitude' => 97.0874,
                'catatan' => 'Ditemukan koloni wereng coklat di sudut timur petak sawah.',
                'status' => 'selesai',
                'verifikator_id' => $verifikatorId,
                'catatan_verifikasi' => 'Laporan valid, sudah ditindaklanjuti.',
            ],
            [
                'user_id' => $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[2] ?? 2,
                'jenis_hama_id' => $hamaIds[1] ?? 2,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(21)->format('Y-m-d'),
                'luas_serangan' => 1.20,
                'tingkat_keparahan' => 'ringan',
                'fase_tanam' => 'Generatif',
                'latitude' => 5.1800,
                'longitude' => 97.1100,
                'catatan' => 'Gejala sundep mulai muncul.',
                'status' => 'ditangani',
                'verifikator_id' => $verifikatorId,
                'catatan_verifikasi' => null,
            ],
            [
                'user_id' => $petaniIds[1] ?? $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[5] ?? 3,
                'jenis_hama_id' => $hamaIds[3] ?? 4,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(46)->format('Y-m-d'),
                'luas_serangan' => 7.80,
                'tingkat_keparahan' => 'berat',
                'fase_tanam' => 'Generatif',
                'latitude' => 5.2000,
                'longitude' => 97.0600,
                'catatan' => 'Serangan tikus sangat parah, banyak batang dipotong.',
                'status' => 'diterima',
                'verifikator_id' => $verifikatorId,
                'catatan_verifikasi' => 'Perlu gropyokan segera.',
            ],
            [
                'user_id' => $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[8] ?? 4,
                'jenis_hama_id' => $hamaIds[2] ?? 3,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(11)->format('Y-m-d'),
                'luas_serangan' => 2.40,
                'tingkat_keparahan' => 'sedang',
                'fase_tanam' => 'Masak Susu',
                'latitude' => 5.1500,
                'longitude' => 97.0950,
                'catatan' => 'Walang sangit menyerang saat padi mulai masak susu.',
                'status' => 'menunggu',
                'verifikator_id' => null,
                'catatan_verifikasi' => null,
            ],
            [
                'user_id' => $petaniIds[1] ?? $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[1] ?? 5,
                'jenis_hama_id' => $hamaIds[0] ?? 1,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(60)->format('Y-m-d'),
                'luas_serangan' => 12.50,
                'tingkat_keparahan' => 'puso',
                'fase_tanam' => 'Vegetatif Akhir',
                'latitude' => 5.1700,
                'longitude' => 97.0800,
                'catatan' => 'Hopperburn total, tanaman sudah mengering semua.',
                'status' => 'diterima',
                'verifikator_id' => $verifikatorId,
                'catatan_verifikasi' => 'Puso dikonfirmasi, perlu bantuan segera.',
            ],
            [
                'user_id' => $petaniIds[0] ?? 1,
                'desa_id' => $desaIds[4] ?? 6,
                'jenis_hama_id' => $hamaIds[4] ?? 5,
                'musim_tanam_id' => $musimId,
                'tanggal_laporan' => now()->subDays(3)->format('Y-m-d'),
                'luas_serangan' => 0.80,
                'tingkat_keparahan' => 'ringan',
                'fase_tanam' => 'Semai',
                'latitude' => 5.1550,
                'longitude' => 97.1050,
                'catatan' => 'Keong mas ditemukan di petak bibit muda.',
                'status' => 'menunggu',
                'verifikator_id' => null,
                'catatan_verifikasi' => null,
            ],
        ];

        foreach ($sampleData as $data) {
            LaporanSerangan::create($data);
        }
    }
}
