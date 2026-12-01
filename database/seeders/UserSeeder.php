<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kecamatan;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Dinas
        User::create([
            'nama'         => 'Administrator Dinas',
            'email'        => 'admin@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567890',
            'role'         => 'admin',
            'kecamatan_id' => null,
        ]);

        // Pimpinan
        User::create([
            'nama'         => 'Kepala Dinas Pertanian',
            'email'        => 'pimpinan@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567891',
            'role'         => 'pimpinan',
            'kecamatan_id' => null,
        ]);

        // Petugas di Lhoksukon
        $kecLhoksukon = Kecamatan::where('nama', 'Lhoksukon')->first();
        User::create([
            'nama'         => 'Ahmad Petugas PPL',
            'email'        => 'petugas@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567892',
            'role'         => 'petugas',
            'kecamatan_id' => $kecLhoksukon?->id,
        ]);

        // Petugas di Baktiya
        $kecBaktiya = Kecamatan::where('nama', 'Baktiya')->first();
        User::create([
            'nama'         => 'Siti POPT Baktiya',
            'email'        => 'petugas2@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567895',
            'role'         => 'petugas',
            'kecamatan_id' => $kecBaktiya?->id,
        ]);

        // Petani di Lhoksukon
        User::create([
            'nama'         => 'Budi Petani Sawah',
            'email'        => 'petani@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567893',
            'role'         => 'petani',
            'kecamatan_id' => $kecLhoksukon?->id,
        ]);

        // Petani di Matangkuli
        $kecMatangkuli = Kecamatan::where('nama', 'Matangkuli')->first();
        User::create([
            'nama'         => 'Zulkifli Gampong Mee',
            'email'        => 'petani2@example.com',
            'password'     => Hash::make('password'),
            'no_hp'        => '081234567894',
            'role'         => 'petani',
            'kecamatan_id' => $kecMatangkuli?->id,
        ]);
    }
}
