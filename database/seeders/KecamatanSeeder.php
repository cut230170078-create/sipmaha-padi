<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Sawang',           'ibukota_kecamatan' => 'Sawang',                'luas_km2' => 384.65, 'jumlah_desa' => 39, 'penduduk_2023' => 40135,  'kepadatan_per_km2' => 104,  'tinggi_mdpl' => 198, 'jarak_ke_ibukota_kab_km' => 47],
            ['nama' => 'Nisam',            'ibukota_kecamatan' => 'Keude Amplah',          'luas_km2' => 114.74, 'jumlah_desa' => 29, 'penduduk_2023' => 20721,  'kepadatan_per_km2' => 181,  'tinggi_mdpl' => 25,  'jarak_ke_ibukota_kab_km' => 24],
            ['nama' => 'Nisam Antara',     'ibukota_kecamatan' => 'Alue Dua',              'luas_km2' => 84.38,  'jumlah_desa' => 6,  'penduduk_2023' => 13967,  'kepadatan_per_km2' => 166,  'tinggi_mdpl' => 362, 'jarak_ke_ibukota_kab_km' => 40],
            ['nama' => 'Banda Baro',       'ibukota_kecamatan' => 'Ulee Nyeue',            'luas_km2' => 42.35,  'jumlah_desa' => 9,  'penduduk_2023' => 8410,   'kepadatan_per_km2' => 199,  'tinggi_mdpl' => 13,  'jarak_ke_ibukota_kab_km' => 30],
            ['nama' => 'Kuta Makmur',      'ibukota_kecamatan' => 'Buloh Blang Ara',       'luas_km2' => 151.32, 'jumlah_desa' => 39, 'penduduk_2023' => 28307,  'kepadatan_per_km2' => 187,  'tinggi_mdpl' => 168, 'jarak_ke_ibukota_kab_km' => 14],
            ['nama' => 'Simpang Keramat',  'ibukota_kecamatan' => 'Kedee Simpang Empat',   'luas_km2' => 79.78,  'jumlah_desa' => 16, 'penduduk_2023' => 10994,  'kepadatan_per_km2' => 138,  'tinggi_mdpl' => 165, 'jarak_ke_ibukota_kab_km' => 16],
            ['nama' => 'Syamtalira Bayu',  'ibukota_kecamatan' => 'Bayu',                  'luas_km2' => 77.53,  'jumlah_desa' => 38, 'penduduk_2023' => 22941,  'kepadatan_per_km2' => 296,  'tinggi_mdpl' => 7,   'jarak_ke_ibukota_kab_km' => 12],
            ['nama' => 'Geureudong Pase',  'ibukota_kecamatan' => 'Mbang',                 'luas_km2' => 269.28, 'jumlah_desa' => 11, 'penduduk_2023' => 5924,   'kepadatan_per_km2' => 22,   'tinggi_mdpl' => 195, 'jarak_ke_ibukota_kab_km' => 34],
            ['nama' => 'Meurah Mulia',     'ibukota_kecamatan' => 'Jungka Gajah',          'luas_km2' => 202.57, 'jumlah_desa' => 50, 'penduduk_2023' => 22304,  'kepadatan_per_km2' => 110,  'tinggi_mdpl' => 25,  'jarak_ke_ibukota_kab_km' => 24],
            ['nama' => 'Matangkuli',       'ibukota_kecamatan' => 'Matang Kuli',           'luas_km2' => 56.94,  'jumlah_desa' => 49, 'penduduk_2023' => 19621,  'kepadatan_per_km2' => 345,  'tinggi_mdpl' => 5,   'jarak_ke_ibukota_kab_km' => 32],
            ['nama' => 'Paya Bakong',      'ibukota_kecamatan' => 'Keude Paya Bakong',     'luas_km2' => 418.32, 'jumlah_desa' => 39, 'penduduk_2023' => 15937,  'kepadatan_per_km2' => 38,   'tinggi_mdpl' => 113, 'jarak_ke_ibukota_kab_km' => 41],
            ['nama' => 'Pirak Timu',       'ibukota_kecamatan' => 'Alue Bungkoh',          'luas_km2' => 67.70,  'jumlah_desa' => 23, 'penduduk_2023' => 9074,   'kepadatan_per_km2' => 134,  'tinggi_mdpl' => 11,  'jarak_ke_ibukota_kab_km' => 35],
            ['nama' => 'Cot Girek',        'ibukota_kecamatan' => 'Cot Girek',             'luas_km2' => 189.00, 'jumlah_desa' => 24, 'penduduk_2023' => 20537,  'kepadatan_per_km2' => 109,  'tinggi_mdpl' => 151, 'jarak_ke_ibukota_kab_km' => 43],
            ['nama' => 'Tanah Jambo Aye',  'ibukota_kecamatan' => 'Panton Labu',           'luas_km2' => 162.98, 'jumlah_desa' => 47, 'penduduk_2023' => 44929,  'kepadatan_per_km2' => 276,  'tinggi_mdpl' => 9,   'jarak_ke_ibukota_kab_km' => 54],
            ['nama' => 'Langkahan',        'ibukota_kecamatan' => 'Langkahan',             'luas_km2' => 150.52, 'jumlah_desa' => 23, 'penduduk_2023' => 23192,  'kepadatan_per_km2' => 154,  'tinggi_mdpl' => 64,  'jarak_ke_ibukota_kab_km' => 70],
            ['nama' => 'Seunuddon',        'ibukota_kecamatan' => 'Seunuddon',             'luas_km2' => 100.63, 'jumlah_desa' => 33, 'penduduk_2023' => 26430,  'kepadatan_per_km2' => 263,  'tinggi_mdpl' => 9,   'jarak_ke_ibukota_kab_km' => 60],
            ['nama' => 'Baktiya',          'ibukota_kecamatan' => 'Alue Ie Puteh',         'luas_km2' => 158.67, 'jumlah_desa' => 57, 'penduduk_2023' => 39463,  'kepadatan_per_km2' => 249,  'tinggi_mdpl' => 10,  'jarak_ke_ibukota_kab_km' => 46],
            ['nama' => 'Baktiya Barat',    'ibukota_kecamatan' => 'Keude Sampoiniet',      'luas_km2' => 83.08,  'jumlah_desa' => 26, 'penduduk_2023' => 19881,  'kepadatan_per_km2' => 239,  'tinggi_mdpl' => 8,   'jarak_ke_ibukota_kab_km' => 40],
            ['nama' => 'Lhoksukon',        'ibukota_kecamatan' => 'Lhoksukon',             'luas_km2' => 243.00, 'jumlah_desa' => 75, 'penduduk_2023' => 51421,  'kepadatan_per_km2' => 212,  'tinggi_mdpl' => 7,   'jarak_ke_ibukota_kab_km' => 31],
            ['nama' => 'Tanah Luas',       'ibukota_kecamatan' => 'Blang Jruen',           'luas_km2' => 30.64,  'jumlah_desa' => 57, 'penduduk_2023' => 26380,  'kepadatan_per_km2' => 861,  'tinggi_mdpl' => 13,  'jarak_ke_ibukota_kab_km' => 24],
            ['nama' => 'Nibong',           'ibukota_kecamatan' => 'Keude Nibong',          'luas_km2' => 44.91,  'jumlah_desa' => 20, 'penduduk_2023' => 11279,  'kepadatan_per_km2' => 251,  'tinggi_mdpl' => 12,  'jarak_ke_ibukota_kab_km' => 22],
            ['nama' => 'Samudera',         'ibukota_kecamatan' => 'Geudong',               'luas_km2' => 43.28,  'jumlah_desa' => 40, 'penduduk_2023' => 28366,  'kepadatan_per_km2' => 655,  'tinggi_mdpl' => 19,  'jarak_ke_ibukota_kab_km' => 15],
            ['nama' => 'Syamtalira Aron',  'ibukota_kecamatan' => 'Simpang Muling',        'luas_km2' => 28.13,  'jumlah_desa' => 34, 'penduduk_2023' => 19910,  'kepadatan_per_km2' => 708,  'tinggi_mdpl' => 8,   'jarak_ke_ibukota_kab_km' => 19],
            ['nama' => 'Tanah Pasir',      'ibukota_kecamatan' => 'Jrat Manyang',          'luas_km2' => 20.38,  'jumlah_desa' => 18, 'penduduk_2023' => 10136,  'kepadatan_per_km2' => 497,  'tinggi_mdpl' => 6,   'jarak_ke_ibukota_kab_km' => 25],
            ['nama' => 'Lapang',           'ibukota_kecamatan' => 'Lapang',                'luas_km2' => 19.27,  'jumlah_desa' => 11, 'penduduk_2023' => 8862,   'kepadatan_per_km2' => 460,  'tinggi_mdpl' => 6,   'jarak_ke_ibukota_kab_km' => 19],
            ['nama' => 'Muara Batu',       'ibukota_kecamatan' => 'Krueng Mane',           'luas_km2' => 33.34,  'jumlah_desa' => 24, 'penduduk_2023' => 28588,  'kepadatan_per_km2' => 857,  'tinggi_mdpl' => 7,   'jarak_ke_ibukota_kab_km' => 31],
            ['nama' => 'Dewantara',        'ibukota_kecamatan' => 'Krueng Geukueh',        'luas_km2' => 39.47,  'jumlah_desa' => 15, 'penduduk_2023' => 46873,  'kepadatan_per_km2' => 1188, 'tinggi_mdpl' => 8,   'jarak_ke_ibukota_kab_km' => 16],
        ];

        foreach ($data as $item) {
            Kecamatan::create($item);
        }
    }
}
