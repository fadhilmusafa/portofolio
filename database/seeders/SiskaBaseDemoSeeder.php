<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TenagaPendidik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiskaBaseDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTeachers();
        $this->seedClassesAndStudents();
        $this->seedRoleUsers();
    }

    private function seedTeachers(): void
    {
        $names = [
            'Ahmad Budi Tanjung',
            'Maya Lestari',
            'Rini Anggraini',
            'Dedi Saputra',
            'Siti Nur Aisyah',
            'Fajar Pratama',
            'Nurul Hidayati',
            'Agus Setiawan',
            'Laila Fitriani',
            'Rizki Ramadhan',
            'Hana Kartika',
            'Yusuf Maulana',
        ];

        foreach ($names as $index => $name) {
            TenagaPendidik::updateOrCreate(
                ['nama_lengkap' => $name],
                [
                    'no_urut' => $index + 1,
                    'nama_tanpa_gelar' => $name,
                    'kode_guru' => 'G'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'jenis_kelamin' => $index % 2 === 0 ? 'L' : 'P',
                    'jabatan_tugas' => 'Guru',
                    'status_kepegawaian' => 'Tetap',
                    'bidang_studi_diajarkan' => 'Umum',
                    'status_aktif' => true,
                ]
            );
        }
    }

    private function seedClassesAndStudents(): void
    {
        $classNames = ['X IPA 1', 'X IPA 2', 'XI IPA 1', 'XI IPA 2', 'XII IPA 1', 'XII IPA 2'];

        foreach ($classNames as $classIndex => $className) {
            $kelas = Kelas::updateOrCreate(
                ['nama_kelas' => $className],
                [
                    'tingkat' => Str::before($className, ' '),
                    'jurusan' => 'IPA',
                    'kode_kelas' => Str::slug($className),
                    'status_aktif' => true,
                ]
            );

            for ($i = 1; $i <= 24; $i++) {
                $studentNumber = ($classIndex * 24) + $i;
                $siswa = Siswa::updateOrCreate(
                    ['nis' => '26'.str_pad((string) $studentNumber, 4, '0', STR_PAD_LEFT)],
                    [
                        'nisn' => '0099'.str_pad((string) $studentNumber, 6, '0', STR_PAD_LEFT),
                        'nama_lengkap' => 'Siswa Demo '.str_pad((string) $studentNumber, 3, '0', STR_PAD_LEFT),
                        'jenis_kelamin' => $i % 2 === 0 ? 'P' : 'L',
                        'tempat_lahir' => 'Bandung',
                        'tanggal_lahir' => now()->subYears(15 + ($classIndex % 3))->subDays($i)->toDateString(),
                        'agama' => 'Islam',
                        'alamat' => 'Alamat demo '.$studentNumber,
                        'nama_ayah' => 'Ayah Demo '.$studentNumber,
                        'nama_ibu' => 'Ibu Demo '.$studentNumber,
                        'no_hp_orang_tua' => '0812'.str_pad((string) $studentNumber, 8, '0', STR_PAD_LEFT),
                        'status_aktif' => true,
                    ]
                );

                SiswaKelas::updateOrCreate(
                    [
                        'id_siswa' => $siswa->id,
                        'id_kelas' => $kelas->id,
                        'tahun_ajaran' => '2025/2026',
                        'semester' => 'Ganjil',
                    ],
                    ['status_aktif' => true]
                );
            }
        }
    }

    private function seedRoleUsers(): void
    {
        $this->upsertUser('kepsek', 'Kepala Sekolah SISKA', 'kepsek@siska.local', 'kepsek');
        $this->upsertUser('bendahara', 'Bendahara SISKA', 'bendahara@siska.local', 'bendahara');

        TenagaPendidik::where('status_aktif', true)->orderBy('id')->get()->each(function (TenagaPendidik $teacher, int $index): void {
            $username = $this->usernameFromName($teacher->nama_tanpa_gelar ?: $teacher->nama_lengkap);
            if (User::where('nama_pengguna', $username)->where('id_tenaga_pendidik', '!=', $teacher->id)->exists()) {
                $username .= $index + 1;
            }

            $this->upsertUser(
                $username,
                $teacher->nama_lengkap,
                $username.'@siska.local',
                'guru',
                $teacher->id
            );
        });
    }

    private function upsertUser(string $username, string $name, string $email, string $role, ?int $teacherId = null): void
    {
        User::updateOrCreate(
            ['nama_pengguna' => $username],
            [
                'id_tenaga_pendidik' => $teacherId,
                'nama_lengkap' => $name,
                'email' => $email,
                'email_verified_at' => now(),
                'kata_sandi' => Hash::make('SISKA-2026'),
                'role' => $role,
                'status_aktif' => true,
            ]
        );

        $roleId = DB::table('peran')->where('nama_peran', $role)->value('id');
        $userId = User::where('nama_pengguna', $username)->value('id');
        if ($roleId && $userId) {
            DB::table('pengguna_peran')->updateOrInsert(
                ['id_pengguna' => $userId, 'id_peran' => $roleId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    private function usernameFromName(string $name): string
    {
        $ignored = ['s.pd', 's.kom', 's.ag', 's.e', 'm.pd', 'm.kom', 'm.ag', 'dr', 'drs', 'dra', 'prof', 'h', 'hj'];
        $words = collect(preg_split('/\s+/', strtolower(preg_replace('/[^a-zA-Z\s.]/', '', $name))))
            ->map(fn ($word) => trim($word, '. '))
            ->filter(fn ($word) => $word !== '' && !in_array($word, $ignored, true));

        return $words->map(fn ($word) => $word[0])->join('') ?: 'guru';
    }
}
