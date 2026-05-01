<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\SiswaKelas;

class MappingSiswaKelas extends Command
{
    protected $signature = 'mapping:siswa-kelas';
    protected $description = 'Mapping siswa ke kelas berdasarkan rombel';

    public function handle()
    {
        $siswaList = Siswa::whereNotNull('rombel')->get();

        $total = 0;
        $skip = 0;

        foreach ($siswaList as $siswa) {

            $kelas = Kelas::where('nama_kelas', $siswa->rombel)->first();

            if (!$kelas) {
                $skip++;
                continue;
            }

            SiswaKelas::firstOrCreate([
                'id_siswa' => $siswa->id,
                'id_kelas' => $kelas->id,
                'tahun_ajaran' => '2025/2026',
                'semester' => 'Ganjil',
            ], [
                'status_aktif' => true,
            ]);

            $total++;
        }

        $this->info("Berhasil mapping: {$total}");
        $this->warn("Tidak ketemu kelas: {$skip}");
    }
}