<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MusimTanam;

class MusimTanamSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'MT I 2023/2024',   'tanggal_mulai' => '2023-10-01', 'tanggal_selesai' => '2024-03-31'],
            ['nama' => 'MT II 2024',        'tanggal_mulai' => '2024-04-01', 'tanggal_selesai' => '2024-09-30'],
            ['nama' => 'MT I 2024/2025',   'tanggal_mulai' => '2024-10-01', 'tanggal_selesai' => '2025-03-31'],
            ['nama' => 'MT II 2025',        'tanggal_mulai' => '2025-04-01', 'tanggal_selesai' => '2025-09-30'],
            ['nama' => 'MT I 2025/2026',   'tanggal_mulai' => '2025-10-01', 'tanggal_selesai' => '2026-03-31'],
        ];

        foreach ($data as $item) {
            MusimTanam::create($item);
        }
    }
}
