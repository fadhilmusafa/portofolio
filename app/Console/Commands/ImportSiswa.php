<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use Carbon\Carbon;

class ImportSiswa extends Command
{
    protected $signature = 'import:siswa';
    protected $description = 'Import data siswa dari CSV';

    public function handle()
    {
        $path = storage_path('app/siswa.csv');

        if (!file_exists($path)) {
            $this->error('File siswa.csv tidak ditemukan di storage/app');
            return;
        }

        $file = fopen($path, 'r');

        $jumlahImport = 0;
        $jumlahSkip = 0;

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            $no = trim($row[0] ?? '');
            $nama = trim($row[1] ?? '');

            // Skip header, baris kosong, dan baris sub-header
            if (
                $no === '' ||
                strtolower($no) === 'no' ||
                !is_numeric($no) ||
                $nama === '' ||
                strtolower($nama) === 'nama'
            ) {
                $jumlahSkip++;
                continue;
            }

            $tanggalLahir = $this->parseTanggal($row[6] ?? null);

            Siswa::create([
                'rombel' => $this->bersihkan($row[42] ?? null),
                'nis' => $this->bersihkan($row[2] ?? null),          // NIPD
                'nisn' => $this->bersihkan($row[4] ?? null),         // NISN
                'nama_lengkap' => $nama,                             // Nama
                'jenis_kelamin' => $this->bersihkan($row[3] ?? null), // JK
                'tempat_lahir' => $this->bersihkan($row[5] ?? null),
                'tanggal_lahir' => $tanggalLahir,
                'agama' => $this->bersihkan($row[8] ?? null),
                'alamat' => $this->bersihkan($row[9] ?? null),
                'nama_ayah' => $this->bersihkan($row[24] ?? null),
                'nama_ibu' => $this->bersihkan($row[30] ?? null),
                'no_hp_orang_tua' => $this->bersihkan($row[19] ?? null), // HP
                'status_aktif' => true,
            ]);

            $jumlahImport++;
        }

        fclose($file);

        $this->info("Import siswa selesai.");
        $this->info("Berhasil import: {$jumlahImport}");
        $this->info("Dilewati: {$jumlahSkip}");
    }

    private function bersihkan($value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        return $value;
    }

    private function parseTanggal($value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}