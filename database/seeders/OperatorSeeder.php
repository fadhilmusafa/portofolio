<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OperatorSeeder extends Seeder
{
    public function run(): void
    {
        $idPengguna = DB::table('pengguna')->insertGetId([
            'nama_pengguna' => 'operator',
            'nama_lengkap' => 'Operator SISKA',
            'email' => 'operator@siska.local',
            'kata_sandi' => Hash::make('password'),
            'role' => 'operator',
            'status_aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $idPeranOperator = DB::table('peran')
            ->where('nama_peran', 'operator')
            ->value('id');

        DB::table('pengguna_peran')->insert([
            'id_pengguna' => $idPengguna,
            'id_peran' => $idPeranOperator,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
