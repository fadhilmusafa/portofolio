<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CekKolomSiswa extends Command
{
    protected $signature = 'cek:kolom-siswa';
    protected $description = 'Cek index kolom CSV siswa';

    public function handle()
    {
        $path = storage_path('app/siswa.csv');

        if (!file_exists($path)) {
            $this->error('File siswa.csv tidak ditemukan.');
            return;
        }

        $file = fopen($path, 'r');

        $barisKe = 0;

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            $barisKe++;

            $this->info("=== BARIS {$barisKe} ===");

            foreach ($row as $index => $value) {
                $this->line($index . ' => ' . $value);
            }

            if ($barisKe >= 3) {
                break;
            }
        }

        fclose($file);
    }
}