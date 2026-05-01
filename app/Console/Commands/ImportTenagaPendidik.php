<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TenagaPendidik;

class ImportTenagaPendidik extends Command
{
    protected $signature = 'import:tenaga-pendidik';
    protected $description = 'Import data tenaga pendidik dari CSV';

    public function handle()
    {
        $path = storage_path('app/tenaga_pendidik.csv');

        if (!file_exists($path)) {
            $this->error('File tidak ditemukan!');
            return;
        }

        $file = fopen($path, 'r');

        $header = fgetcsv($file); // skip header

        while (($row = fgetcsv($file)) !== false) {

            // Skip baris aneh
            if (!isset($row[1]) || $row[1] == '2') {
                continue;
            }

            $namaLengkap = trim($row[1]);

            // Pisahkan nama & gelar
            $parts = explode(',', $namaLengkap);
            $nama = trim($parts[0]);
            $gelar = isset($parts[1]) ? trim($parts[1]) : null;

            TenagaPendidik::create([
                'no_urut' => !empty(trim($row[0] ?? '')) ? trim($row[0]) : null,
                'nama_tanpa_gelar' => $nama,
                'gelar_belakang' => $gelar,
                'nama_lengkap' => $namaLengkap,
                'kode_guru' => $row[2] ?? null,
                'tempat_lahir' => $row[3] ?? null,
                'tanggal_lahir_teks' => $row[4] ?? null,
                'jenis_kelamin' => $row[5] ?? null,
                'agama' => $row[6] ?? null,
                'jabatan_tugas' => $row[7] ?? null,
                'status_kepegawaian' => $row[8] ?? null,
                'nip_nuptk_pegawai_id' => $row[9] ?? null,
                'golongan_inpassing' => $row[10] ?? null,
                'tmt_menjadi_guru_tu' => $row[11] ?? null,
                'ijazah_terakhir' => $row[12] ?? null,
                'tahun_lulus' => !empty(trim($row[13] ?? '')) ? trim($row[13]) : null,
                'jurusan' => $row[14] ?? null,
                'bidang_studi_diajarkan' => $row[15] ?? null,
                'alamat_rumah' => $row[16] ?? null,
                'status_aktif' => true,
            ]);
        }

        fclose($file);

        $this->info('Import tenaga pendidik berhasil!');
    }
}