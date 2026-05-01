<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeranSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'nama_peran' => 'operator',
                'keterangan' => 'Mengelola seluruh data sistem SISKA',
            ],
            [
                'nama_peran' => 'guru',
                'keterangan' => 'Mengelola absensi dan nilai siswa',
            ],
            [
                'nama_peran' => 'kepsek',
                'keterangan' => 'Memantau dashboard, rekap absensi, dan nilai',
            ],
            [
                'nama_peran' => 'bendahara',
                'keterangan' => 'Mengelola tagihan dan pembayaran siswa',
            ],
            [
                'nama_peran' => 'siswa',
                'keterangan' => 'Melihat jadwal, nilai, absensi, dan tagihan pribadi',
            ],
            [
                'nama_peran' => 'orang_tua',
                'keterangan' => 'Melihat data akademik dan pembayaran anak',
            ],
        ] as $peran) {
            DB::table('peran')->updateOrInsert(
                ['nama_peran' => $peran['nama_peran']],
                ['keterangan' => $peran['keterangan'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
