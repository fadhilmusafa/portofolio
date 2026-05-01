<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PeranSeeder::class,
            OperatorSeeder::class,
            JenisNilaiSeeder::class,
            MataPelajaranSeeder::class,
            SiskaBaseDemoSeeder::class,
            DemoMvpSeeder::class,
            DenahKelasPairSeeder::class,
        ]);
    }
}
