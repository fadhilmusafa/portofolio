<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\TenagaPendidik;
use Illuminate\Support\Facades\Hash;

class GenerateAkunGuru extends Command
{
    protected $signature = 'generate:akun-guru';
    protected $description = 'Generate akun login guru dari tabel tenaga_pendidik';

    public function handle()
    {
        $guruList = TenagaPendidik::whereNotNull('kode_guru')
            ->where('kode_guru', '!=', '')
            ->whereNotNull('tmt_menjadi_guru_tu')
            ->where('tmt_menjadi_guru_tu', '!=', '')
            ->get();

        $dibuat = 0;
        $diupdate = 0;
        $diskip = 0;

        foreach ($guruList as $guru) {
            $username = trim($guru->kode_guru);
            $password = preg_replace('/[^0-9]/', '', $guru->tmt_menjadi_guru_tu);

            if ($username === '' || $password === '') {
                $diskip++;
                continue;
            }

            $user = User::where('nama_pengguna', $username)->first();

            if ($user) {
                $user->update([
                    'nama_lengkap' => $guru->nama_lengkap,
                    'email' => null,
                    'kata_sandi' => Hash::make($password),
                    'role' => 'guru',
                    'id_tenaga_pendidik' => $guru->id,
                    'status_aktif' => true,
                ]);

                $diupdate++;
            } else {
                User::create([
                    'nama_pengguna' => $username,
                    'nama_lengkap' => $guru->nama_lengkap,
                    'email' => null,
                    'kata_sandi' => Hash::make($password),
                    'role' => 'guru',
                    'id_tenaga_pendidik' => $guru->id,
                    'status_aktif' => true,
                ]);

                $dibuat++;
            }
        }

        $this->info("Akun guru dibuat: {$dibuat}");
        $this->info("Akun guru diupdate: {$diupdate}");
        $this->warn("Data diskip: {$diskip}");
    }
}