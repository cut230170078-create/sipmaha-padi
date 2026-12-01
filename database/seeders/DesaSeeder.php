<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Desa;
use App\Models\Kecamatan;

class DesaSeeder extends Seeder
{
    public function run(): void
    {
        // Desa sampel untuk kecamatan utama
        $desaData = [
            'Lhoksukon' => [
                'Lhoksukon', 'Meucat', 'Blang Tualang', 'Gampong Barat',
                'Blang Panjoe', 'Meunasah Kulam', 'Blang Bungong', 'Tanjong Seutui',
                'Lancok', 'Pante Lhong', 'Geulumpang Payong', 'Teungoh',
                'Pulo Harapan', 'Gampong Teungoh', 'Meunasah Timu',
            ],
            'Baktiya' => [
                'Alue Ie Puteh', 'Meunasah Reudeup', 'Lhok Mee', 'Pulo Rungkom',
                'Blang Dalam', 'Cot Seulamat', 'Meunasah Keude', 'Blang Pulo',
                'Seunong', 'Cot Mane', 'Gampong Baro', 'Ulee Tanoh',
            ],
            'Matangkuli' => [
                'Matang Kuli', 'Meucat', 'Reuleut Timu', 'Reuleut Barat',
                'Lhok Reuhat', 'Blang Pandak', 'Seuneubok', 'Meunasah Krueng',
                'Keude Matangkuli', 'Pulo Iboih', 'Blang Seuneubok',
            ],
            'Tanah Luas' => [
                'Blang Jruen', 'Cot Bak U', 'Lancok', 'Rhieng Blang',
                'Meunasah Bie', 'Pulo Meutia', 'Meunasah Aron', 'Keude Aceh',
                'Dayah Blang', 'Meunasah Pulo',
            ],
            'Dewantara' => [
                'Krueng Geukueh', 'Paloh Gadeng', 'Tambon Baroh', 'Tambon Tunong',
                'Keude Krueng Geukueh', 'Blang Naleung Mameh', 'Meunasah Mee',
                'Paya Pasi', 'Mon Geudong', 'Ulee Blang',
            ],
            'Syamtalira Bayu' => [
                'Bayu', 'Meunasah Teungoh', 'Blang Lango', 'Cot Krueng',
                'Pulo Rungkom', 'Tanjong', 'Gampong Teungoh', 'Meunasah Kulam',
                'Blang Baro', 'Lhok Seumira',
            ],
            'Samudera' => [
                'Geudong', 'Keude Samudera', 'Blang Ara', 'Pulo Ie',
                'Meunasah Mee', 'Mon Ara', 'Rambong', 'Lancok',
                'Seuneubok', 'Meunasah Teungoh',
            ],
            'Tanah Jambo Aye' => [
                'Panton Labu', 'Matang Maneh', 'Cot Meurak', 'Meucat',
                'Tanjong Mulieng', 'Blang Me', 'Keude Panton Labu',
                'Meunasah Aron', 'Pulo Rungkom', 'Blang Bintang',
            ],
            'Nisam' => [
                'Keude Amplah', 'Blang Kuta', 'Lhok Reuhat', 'Meunasah Tgk. Kari',
                'Cot Bak U', 'Pulo Meutia', 'Seuneubok', 'Blang Panjoe',
            ],
            'Kuta Makmur' => [
                'Buloh Blang Ara', 'Cot Mane', 'Meunasah Keude', 'Blang Dalam',
                'Seunong', 'Gampong Baro', 'Lhok Mee', 'Blang Raya',
                'Meunasah Timu', 'Cot Panglima',
            ],
        ];

        foreach ($desaData as $kecamatanNama => $desaList) {
            $kecamatan = Kecamatan::where('nama', $kecamatanNama)->first();
            if ($kecamatan) {
                foreach ($desaList as $desaNama) {
                    Desa::create([
                        'kecamatan_id' => $kecamatan->id,
                        'nama' => $desaNama,
                    ]);
                }
            }
        }

        // Tambahkan satu desa untuk kecamatan lainnya (minimal)
        $kecamatanLainnya = Kecamatan::whereNotIn('nama', array_keys($desaData))->get();
        foreach ($kecamatanLainnya as $kec) {
            Desa::create([
                'kecamatan_id' => $kec->id,
                'nama' => 'Gampong ' . $kec->ibukota_kecamatan,
            ]);
            Desa::create([
                'kecamatan_id' => $kec->id,
                'nama' => 'Meunasah Keude',
            ]);
            Desa::create([
                'kecamatan_id' => $kec->id,
                'nama' => 'Blang Baro',
            ]);
        }
    }
}
