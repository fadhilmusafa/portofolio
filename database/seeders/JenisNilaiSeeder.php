<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisNilai;

class JenisNilaiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'Tugas', 'bobot' => 20],
            ['nama_jenis' => 'Ulangan Harian', 'bobot' => 25],
            ['nama_jenis' => 'UTS', 'bobot' => 25],
            ['nama_jenis' => 'UAS', 'bobot' => 30],
        ];

        foreach ($data as $item) {
            JenisNilai::updateOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                [
                    'bobot' => $item['bobot'],
                    'status_aktif' => true,
                ]
            );
        }
    }
}