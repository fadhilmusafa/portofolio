<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Pendidikan Agama',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
            'Sejarah',
            'PJOK',
            'Informatika',
            'Dasar-Dasar Program Keahlian',
            'Projek Kreatif dan Kewirausahaan',
            'Manajemen SDM',
            'Akuntansi',
            'Administrasi Perkantoran',
            'Bisnis Ritel',
            'Rekayasa Perangkat Lunak',
            'Teknik Komputer dan Jaringan',
        ];

        foreach ($data as $namaMapel) {
            MataPelajaran::updateOrCreate(
                ['nama_mapel' => $namaMapel],
                [
                    'kode_mapel' => strtoupper(substr(str_replace(' ', '', $namaMapel), 0, 6)),
                    'kelompok' => null,
                    'status_aktif' => true,
                ]
            );
        }
    }
}