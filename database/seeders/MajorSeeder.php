<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        Major::create([
            'name' => 'S1 Teknik Informatika',
            'code' => '0001',
            'description' => 'Prodi yang mempelajari ilmu tentang Teknik Informatika',
        ]);

        Major::create([
            'name' => 'S1 Sistem Informasi',
            'code' => '0002',
            'description' => 'Prodi yang mempelajari ilmu tentang Sistem Informasi',
        ]);
    }
}