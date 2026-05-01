<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OperatorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengguna')->updateOrInsert(
            ['nama_pengguna' => 'operator'],
            [
                'nama_lengkap' => 'Operator SISKA',
                'email' => 'operator@siska.local',
                'email_verified_at' => now(),
                'kata_sandi' => Hash::make('SISKA-2026'),
                'role' => 'operator',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $idPengguna = DB::table('pengguna')->where('nama_pengguna', 'operator')->value('id');

        $idPeranOperator = DB::table('peran')
            ->where('nama_peran', 'operator')
            ->value('id');

        DB::table('pengguna_peran')->updateOrInsert(
            ['id_pengguna' => $idPengguna, 'id_peran' => $idPeranOperator],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}
