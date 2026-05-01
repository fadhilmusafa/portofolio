<?php

namespace Database\Seeders;

use App\Models\DenahKelas;
use App\Models\DenahKelasItem;
use App\Models\SiswaKelas;
use Illuminate\Database\Seeder;

class DenahKelasPairSeeder extends Seeder
{
    public function run(): void
    {
        DenahKelas::with('kelas')->get()->each(function (DenahKelas $denah): void {
            DenahKelasItem::where('id_denah', $denah->id)->where('tipe_item', 'meja')->delete();

            $students = SiswaKelas::where('id_kelas', $denah->id_kelas)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->get()
                ->values();

            foreach ($students->chunk(2)->values() as $index => $pair) {
                $pair = $pair->values();
                DenahKelasItem::create([
                    'id_denah' => $denah->id,
                    'tipe_item' => 'meja',
                    'posisi_x' => 120 + (($index % 4) * 170),
                    'posisi_y' => 110 + (intdiv($index, 4) * 96),
                    'lebar' => 148,
                    'tinggi' => 76,
                    'id_siswa' => $pair->get(0)?->id_siswa,
                    'id_siswa_2' => $pair->get(1)?->id_siswa,
                    'label' => 'Meja '.($index + 1),
                ]);
            }
        });

        $this->command?->info('Denah kelas sudah disusun ulang: 2 siswa per meja dan semua siswa aktif masuk.');
    }
}
