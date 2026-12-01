<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisHama;

class JenisHamaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Wereng Coklat',
                'deskripsi' => 'Nilaparvata lugens. Serangga kecil berwarna coklat yang menghisap cairan batang padi, menyebabkan gejala hopperburn (daun dan batang mengering seperti terbakar). Berkembang biak sangat cepat dan dapat menyebabkan puso dalam waktu singkat.',
                'rekomendasi' => 'Gunakan varietas tahan wereng (Inpari 13, Inpari 32, Inpari 42). Semprot insektisida berbahan aktif buprofezin atau imidakloprid sesuai dosis. Hindari pemupukan nitrogen berlebihan. Keringkan sawah secara berkala (intermitten irrigation).',
                'ambang_batas' => 5.00,
            ],
            [
                'nama' => 'Penggerek Batang',
                'deskripsi' => 'Scirpophaga spp. Larva menggerek batang padi dari dalam. Pada fase vegetatif menyebabkan "sundep" (anakan mati), pada fase generatif menyebabkan "beluk" (malai kosong/tidak berisi). Serangan berat dapat merusak lebih dari 50% tanaman.',
                'rekomendasi' => 'Kumpulkan dan musnahkan kelompok telur. Gunakan insektisida karbofuran atau fipronil pada saat tanaman umur 15-25 HST. Sanitasi lahan setelah panen dengan membakar/memotong tunggul. Pelepasan parasitoid Trichogramma spp.',
                'ambang_batas' => 5.00,
            ],
            [
                'nama' => 'Walang Sangit',
                'deskripsi' => 'Leptocorisa oratorius. Serangga berukuran sedang dengan bau khas menyengat. Menghisap bulir padi saat fase pengisian (susu hingga masak), menyebabkan bulir hampa atau berbercak coklat. Aktif pagi dan sore hari.',
                'rekomendasi' => 'Semprot insektisida malathion atau BPMC pada pagi hari. Tangkap menggunakan jaring serangga. Bersihkan gulma di sekitar sawah. Serentak tanam untuk memutus siklus hidup. Pasang lampu perangkap.',
                'ambang_batas' => 10.00,
            ],
            [
                'nama' => 'Tikus Sawah',
                'deskripsi' => 'Rattus argentiventer. Memotong batang padi dan memakan bulir pada semua fase pertumbuhan. Paling aktif menyerang pada malam hari. Menyebabkan kerusakan parah terutama di daerah yang berbatasan dengan hutan atau pemukiman.',
                'rekomendasi' => 'Gropyokan massal secara serempak. Pasang perangkap dan umpan beracun (rodentisida). Fumigasi lubang tikus. Jaga kebersihan pematang. Pelihara burung hantu (Tyto alba) sebagai predator alami.',
                'ambang_batas' => 2.00,
            ],
            [
                'nama' => 'Keong Mas',
                'deskripsi' => 'Pomacea canaliculata. Siput air yang memakan bibit padi muda (umur 1-30 HST) pada malam hari. Dapat memusnahkan seluruh bibit dalam waktu singkat. Telur berwarna merah muda bergerombol di batang.',
                'rekomendasi' => 'Pungut manual keong dan telur. Pasang saringan pada saluran irigasi. Gunakan molluskisida niklosamida. Pengaturan air (keringkan petak sawah 2-3 hari). Bebekkan itik/bebek di sawah sebelum tanam.',
                'ambang_batas' => 5.00,
            ],
            [
                'nama' => 'Ulat Grayak',
                'deskripsi' => 'Spodoptera litura. Ulat bergerak dalam kelompok besar memakan daun padi secara masif. Serangan parah menyebabkan daun habis dimakan meninggalkan hanya batang dan tulang daun (gundulisasi). Aktif pada malam hari.',
                'rekomendasi' => 'Semprot insektisida klorpirifos atau deltametrin saat populasi tinggi. Kumpulkan dan musnahkan kelompok telur dan ulat muda. Penyemprotan dilakukan pada malam hari. Gunakan perangkap lampu untuk ngengat dewasa.',
                'ambang_batas' => 8.00,
            ],
        ];

        foreach ($data as $item) {
            JenisHama::create($item);
        }
    }
}
