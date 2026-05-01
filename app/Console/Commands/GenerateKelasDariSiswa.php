<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Kelas;

class GenerateKelasDariSiswa extends Command
{
    protected $signature = 'generate:kelas';
    protected $description = 'Generate kelas dari data siswa';

    public function handle()
    {
        $rombels = Siswa::whereNotNull('rombel')
            ->distinct()
            ->pluck('rombel');

        foreach ($rombels as $rombel) {

            if (!$rombel) continue;

            // Parsing contoh: XI RPL.1
            $tingkat = substr($rombel, 0, 2); // XI
            $jurusan = null;

            if (str_contains($rombel, 'RPL')) {
                $jurusan = 'RPL';
            } elseif (str_contains($rombel, 'AKL')) {
                $jurusan = 'AKL';
            } elseif (str_contains($rombel, 'MPLB')) {
                $jurusan = 'MPLB';
            }

            Kelas::firstOrCreate([
                'nama_kelas' => $rombel
            ], [
                'tingkat' => $tingkat,
                'jurusan' => $jurusan,
                'kode_kelas' => str_replace(' ', '-', $rombel),
                'status_aktif' => true,
            ]);
        }

        $this->info('Kelas berhasil digenerate!');
    }
}