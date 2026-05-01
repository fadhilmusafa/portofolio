<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\CatatanRapor;
use App\Models\DenahKelas;
use App\Models\DenahKelasItem;
use App\Models\GuruMataPelajaran;
use App\Models\JenisNilai;
use App\Models\JenisTagihan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiSiswa;
use App\Models\Pembayaran;
use App\Models\Rapor;
use App\Models\SemesterAkademik;
use App\Models\SiswaKelas;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\TenagaPendidik;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DemoMvpSeeder extends Seeder
{
    private const TAHUN_AJARAN = '2025/2026';
    private const SEMESTER = 'Ganjil';
    private const KETERANGAN = 'Data dummy MVP SISKA';

    public function run(): void
    {
        $this->seedPeriodeAkademik();
        $jenisNilai = $this->seedJenisNilai();

        $guru = TenagaPendidik::where('status_aktif', true)->orderBy('id')->get();
        $kelas = Kelas::where('status_aktif', true)->orderBy('id')->get();
        $mapel = MataPelajaran::where('status_aktif', true)->orderBy('id')->take(6)->get();

        if ($guru->isEmpty() || $kelas->isEmpty() || $mapel->isEmpty()) {
            $this->command?->warn('Seeder demo dilewati karena data guru, kelas, atau mata pelajaran belum lengkap.');
            return;
        }

        $this->seedWaliKelas($kelas, $guru);
        $this->seedGuruMapel($kelas, $guru, $mapel);
        $this->seedNilaiDanRapor($kelas, $jenisNilai);
        $this->seedKeuangan($kelas);
        $this->seedDenahKelas($kelas);

        AuditLog::create([
            'nama_user' => 'system',
            'role' => 'seeder',
            'aksi' => 'seed',
            'modul' => 'demo_mvp',
            'data_id' => self::TAHUN_AJARAN.'-'.self::SEMESTER,
            'nilai_sesudah' => [
                'nilai' => NilaiSiswa::count(),
                'tagihan' => Tagihan::count(),
                'pembayaran' => Pembayaran::count(),
                'rapor' => Rapor::count(),
            ],
        ]);

        $this->command?->info('Data dummy MVP selesai dibuat atau diperbarui.');
    }

    private function seedPeriodeAkademik(): void
    {
        TahunAjaran::where('nama', '!=', self::TAHUN_AJARAN)->update(['status_aktif' => false]);

        $tahun = TahunAjaran::updateOrCreate(
            ['nama' => self::TAHUN_AJARAN],
            [
                'tanggal_mulai' => '2025-07-01',
                'tanggal_selesai' => '2026-06-30',
                'status_aktif' => true,
            ]
        );

        SemesterAkademik::where('id_tahun_ajaran', $tahun->id)
            ->where('nama', '!=', self::SEMESTER)
            ->update(['status_aktif' => false]);

        SemesterAkademik::updateOrCreate(
            ['id_tahun_ajaran' => $tahun->id, 'nama' => self::SEMESTER],
            [
                'tanggal_mulai' => '2025-07-01',
                'tanggal_selesai' => '2025-12-20',
                'status_aktif' => true,
            ]
        );
    }

    private function seedJenisNilai(): Collection
    {
        collect([
            ['nama_jenis' => 'Harian', 'bobot' => 30],
            ['nama_jenis' => 'Tugas', 'bobot' => 20],
            ['nama_jenis' => 'UTS', 'bobot' => 25],
            ['nama_jenis' => 'UAS', 'bobot' => 25],
        ])->each(function (array $item): void {
            JenisNilai::updateOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                ['bobot' => $item['bobot'], 'status_aktif' => true]
            );
        });

        return JenisNilai::where('status_aktif', true)->orderBy('id')->get();
    }

    private function seedWaliKelas(Collection $kelas, Collection $guru): void
    {
        $guruAcak = $guru->shuffle()->values();

        foreach ($kelas as $index => $row) {
            $existing = WaliKelas::where('id_kelas', $row->id)
                ->where('tahun_ajaran', self::TAHUN_AJARAN)
                ->where('semester', self::SEMESTER)
                ->where('status_aktif', true)
                ->first();

            if ($existing) {
                continue;
            }

            WaliKelas::create([
                'id_tenaga_pendidik' => $guruAcak[$index % $guruAcak->count()]->id,
                'id_kelas' => $row->id,
                'tahun_ajaran' => self::TAHUN_AJARAN,
                'semester' => self::SEMESTER,
                'tanggal_mulai' => '2025-07-01',
                'status_aktif' => true,
            ]);
        }
    }

    private function seedGuruMapel(Collection $kelas, Collection $guru, Collection $mapel): void
    {
        foreach ($kelas as $kelasIndex => $kelasRow) {
            foreach ($mapel as $mapelIndex => $mapelRow) {
                $exists = GuruMataPelajaran::where('id_kelas', $kelasRow->id)
                    ->where('id_mata_pelajaran', $mapelRow->id)
                    ->where('tahun_ajaran', self::TAHUN_AJARAN)
                    ->where('semester', self::SEMESTER)
                    ->where('status_aktif', true)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $guruRow = $guru[(($kelasIndex * 3) + $mapelIndex) % $guru->count()];
                GuruMataPelajaran::create([
                    'id_tenaga_pendidik' => $guruRow->id,
                    'id_mata_pelajaran' => $mapelRow->id,
                    'id_kelas' => $kelasRow->id,
                    'tahun_ajaran' => self::TAHUN_AJARAN,
                    'semester' => self::SEMESTER,
                    'status_aktif' => true,
                ]);
            }
        }
    }

    private function seedNilaiDanRapor(Collection $kelas, Collection $jenisNilai): void
    {
        foreach ($kelas as $kelasRow) {
            $siswaKelas = SiswaKelas::where('id_kelas', $kelasRow->id)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->take(18)
                ->get();

            $assignments = GuruMataPelajaran::where('id_kelas', $kelasRow->id)
                ->where('tahun_ajaran', self::TAHUN_AJARAN)
                ->where('semester', self::SEMESTER)
                ->where('status_aktif', true)
                ->orderBy('id_mata_pelajaran')
                ->get()
                ->unique('id_mata_pelajaran')
                ->values();

            if ($siswaKelas->isEmpty() || $assignments->isEmpty()) {
                continue;
            }

            $wali = WaliKelas::where('id_kelas', $kelasRow->id)
                ->where('tahun_ajaran', self::TAHUN_AJARAN)
                ->where('semester', self::SEMESTER)
                ->where('status_aktif', true)
                ->first();

            foreach ($siswaKelas->take(12)->values() as $siswaIndex => $siswaRow) {
                foreach ($assignments as $assignmentIndex => $assignment) {
                    foreach ($jenisNilai as $jenisIndex => $jenis) {
                        $nilaiAngka = 72 + (($siswaIndex + $assignmentIndex + $jenisIndex) % 24);

                        NilaiSiswa::updateOrCreate(
                            [
                                'id_siswa' => $siswaRow->id_siswa,
                                'id_kelas' => $kelasRow->id,
                                'id_mata_pelajaran' => $assignment->id_mata_pelajaran,
                                'id_jenis_nilai' => $jenis->id,
                                'tahun_ajaran' => self::TAHUN_AJARAN,
                                'semester' => self::SEMESTER,
                            ],
                            [
                                'id_tenaga_pendidik' => $assignment->id_tenaga_pendidik,
                                'nilai' => $nilaiAngka,
                                'status' => 'submitted',
                                'submitted_at' => now(),
                                'locked_at' => null,
                                'keterangan' => self::KETERANGAN,
                            ]
                        );
                    }
                }

                $rapor = Rapor::updateOrCreate(
                    [
                        'id_siswa' => $siswaRow->id_siswa,
                        'id_kelas' => $kelasRow->id,
                        'tahun_ajaran' => self::TAHUN_AJARAN,
                        'semester' => self::SEMESTER,
                    ],
                    [
                        'status' => $siswaIndex === 0 ? 'final' : 'nilai_lengkap',
                        'finalized_at' => $siswaIndex === 0 ? now() : null,
                        'wali_signature_name' => $siswaIndex === 0 ? ($wali?->guru?->nama_lengkap ?? 'Wali Kelas') : null,
                        'wali_signed_at' => $siswaIndex === 0 ? now() : null,
                    ]
                );

                CatatanRapor::updateOrCreate(
                    ['id_rapor' => $rapor->id],
                    [
                        'id_tenaga_pendidik' => $wali?->id_tenaga_pendidik,
                        'catatan' => 'Perkembangan belajar baik. Pertahankan kedisiplinan dan keaktifan di kelas.',
                    ]
                );

                if ($siswaIndex === 0) {
                    NilaiSiswa::where('id_siswa', $siswaRow->id_siswa)
                        ->where('id_kelas', $kelasRow->id)
                        ->where('tahun_ajaran', self::TAHUN_AJARAN)
                        ->where('semester', self::SEMESTER)
                        ->update(['status' => 'locked', 'locked_at' => now()]);
                }
            }

            foreach ($siswaKelas->slice(12, 6) as $siswaRow) {
                Rapor::firstOrCreate(
                    [
                        'id_siswa' => $siswaRow->id_siswa,
                        'id_kelas' => $kelasRow->id,
                        'tahun_ajaran' => self::TAHUN_AJARAN,
                        'semester' => self::SEMESTER,
                    ],
                    ['status' => 'menunggu_nilai']
                );
            }
        }
    }

    private function seedKeuangan(Collection $kelas): void
    {
        $jenis = collect([
            ['nama_tagihan' => 'SPP Bulanan', 'nominal_default' => 250000],
            ['nama_tagihan' => 'Uang Ujian Semester', 'nominal_default' => 150000],
            ['nama_tagihan' => 'Seragam Sekolah', 'nominal_default' => 350000],
            ['nama_tagihan' => 'Buku Paket', 'nominal_default' => 200000],
        ])->map(function (array $item) {
            return JenisTagihan::updateOrCreate(
                ['nama_tagihan' => $item['nama_tagihan']],
                [
                    'nominal_default' => $item['nominal_default'],
                    'keterangan' => self::KETERANGAN,
                    'status_aktif' => true,
                ]
            );
        })->values();

        $petugas = User::whereIn('role', ['bendahara', 'operator'])->orderBy('role')->first();

        foreach ($kelas as $kelasRow) {
            $siswaKelas = SiswaKelas::where('id_kelas', $kelasRow->id)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->take(8)
                ->get();

            foreach ($siswaKelas as $siswaIndex => $siswaRow) {
                $spp = $jenis->firstWhere('nama_tagihan', 'SPP Bulanan');
                $bulanSpp = collect(['2025-07-01', '2025-08-01', '2025-09-01', '2025-10-01', '2025-11-01', '2025-12-01', '2026-01-01', '2026-02-01', '2026-03-01', '2026-04-01', '2026-05-01', '2026-06-01']);

                foreach ($bulanSpp as $bulanIndex => $periode) {
                    $tagihan = Tagihan::firstOrCreate(
                        [
                            'id_siswa' => $siswaRow->id_siswa,
                            'id_kelas' => $kelasRow->id,
                            'id_jenis_tagihan' => $spp->id,
                            'periode_bulan' => $periode,
                            'keterangan' => self::KETERANGAN,
                        ],
                        [
                            'nominal' => $spp->nominal_default,
                            'total_bayar' => 0,
                            'tanggal_tagihan' => $periode,
                            'jatuh_tempo' => date('Y-m-15', strtotime($periode)),
                            'status' => 'belum_bayar',
                        ]
                    );

                    if (!Pembayaran::where('id_tagihan', $tagihan->id)->exists()) {
                        $paidUntil = 4 + (($siswaIndex + $kelasRow->id) % 7);
                        if ($bulanIndex < $paidUntil) {
                            Pembayaran::create([
                                'id_tagihan' => $tagihan->id,
                                'id_pengguna' => $petugas?->id,
                                'tanggal_bayar' => date('Y-m-08', strtotime($periode)),
                                'nominal_bayar' => (float) $tagihan->nominal,
                                'metode' => ($bulanIndex + $siswaIndex) % 2 === 0 ? 'Tunai' : 'Transfer',
                                'nomor_kwitansi' => 'KWT-SPP-'.str_pad((string) $tagihan->id, 6, '0', STR_PAD_LEFT),
                                'keterangan' => self::KETERANGAN,
                            ]);
                        } elseif ($bulanIndex === $paidUntil && $siswaIndex % 4 === 0) {
                            Pembayaran::create([
                                'id_tagihan' => $tagihan->id,
                                'id_pengguna' => $petugas?->id,
                                'tanggal_bayar' => date('Y-m-10', strtotime($periode)),
                                'nominal_bayar' => (float) $tagihan->nominal / 2,
                                'metode' => 'Tunai',
                                'nomor_kwitansi' => 'KWT-SPP-'.str_pad((string) $tagihan->id, 6, '0', STR_PAD_LEFT),
                                'keterangan' => self::KETERANGAN,
                            ]);
                        }
                    }

                    $this->refreshStatusTagihan($tagihan);
                }

                $jenisUntukSiswa = $jenis->reject(fn ($row) => $row->id === $spp->id)->take($siswaIndex % 3 === 0 ? 3 : 1);

                foreach ($jenisUntukSiswa as $jenisRow) {
                    $tagihan = Tagihan::firstOrCreate(
                        [
                            'id_siswa' => $siswaRow->id_siswa,
                            'id_kelas' => $kelasRow->id,
                            'id_jenis_tagihan' => $jenisRow->id,
                            'periode_bulan' => '2026-05-01',
                            'tanggal_tagihan' => '2026-05-01',
                            'keterangan' => self::KETERANGAN,
                        ],
                        [
                            'nominal' => $jenisRow->nominal_default,
                            'total_bayar' => 0,
                            'jatuh_tempo' => '2026-05-15',
                            'status' => 'belum_bayar',
                        ]
                    );

                    if (Pembayaran::where('id_tagihan', $tagihan->id)->exists()) {
                        $this->refreshStatusTagihan($tagihan);
                        continue;
                    }

                    $selector = ($siswaRow->id_siswa + $kelasRow->id + $jenisRow->id) % 10;
                    if ($selector >= 8) {
                        $tagihan->update(['total_bayar' => 0, 'status' => 'belum_bayar']);
                        continue;
                    }

                    $nominalBayar = $selector <= 5
                        ? (float) $tagihan->nominal
                        : floor(((float) $tagihan->nominal * 0.5) / 5000) * 5000;

                    Pembayaran::create([
                        'id_tagihan' => $tagihan->id,
                        'id_pengguna' => $petugas?->id,
                        'tanggal_bayar' => $selector <= 5 ? '2026-05-03' : '2026-05-07',
                        'nominal_bayar' => $nominalBayar,
                        'metode' => $selector % 2 === 0 ? 'Tunai' : 'Transfer',
                        'nomor_kwitansi' => 'KWT-DEMO-'.str_pad((string) $tagihan->id, 6, '0', STR_PAD_LEFT),
                        'keterangan' => self::KETERANGAN,
                    ]);

                    $this->refreshStatusTagihan($tagihan);
                }
            }
        }
    }

    private function seedDenahKelas(Collection $kelas): void
    {
        foreach ($kelas as $kelasRow) {
            $wali = WaliKelas::where('id_kelas', $kelasRow->id)
                ->where('tahun_ajaran', self::TAHUN_AJARAN)
                ->where('semester', self::SEMESTER)
                ->where('status_aktif', true)
                ->first();

            $denah = DenahKelas::firstOrCreate(
                [
                    'id_kelas' => $kelasRow->id,
                    'tahun_ajaran' => self::TAHUN_AJARAN,
                    'semester' => self::SEMESTER,
                    'nama_denah' => 'Denah Reguler',
                ],
                [
                    'id_tenaga_pendidik' => $wali?->id_tenaga_pendidik,
                    'status_aktif' => true,
                ]
            );

            DenahKelasItem::where('id_denah', $denah->id)->where('tipe_item', 'meja')->delete();

            DenahKelasItem::firstOrCreate(
                ['id_denah' => $denah->id, 'tipe_item' => 'papan_tulis'],
                [
                    'posisi_x' => 230,
                    'posisi_y' => 24,
                    'lebar' => 260,
                    'tinggi' => 44,
                    'label' => 'Papan Tulis',
                ]
            );

            DenahKelasItem::firstOrCreate(
                ['id_denah' => $denah->id, 'tipe_item' => 'pintu'],
                [
                    'posisi_x' => 24,
                    'posisi_y' => 320,
                    'lebar' => 70,
                    'tinggi' => 120,
                    'label' => 'Pintu',
                ]
            );

            $siswaKelas = SiswaKelas::where('id_kelas', $kelasRow->id)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->get()
                ->values();

            foreach ($siswaKelas->chunk(2)->values() as $index => $pair) {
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
        }
    }

    private function refreshStatusTagihan(Tagihan $tagihan): void
    {
        $totalBayar = Pembayaran::where('id_tagihan', $tagihan->id)->sum('nominal_bayar');

        $tagihan->update([
            'total_bayar' => $totalBayar,
            'status' => $totalBayar <= 0
                ? 'belum_bayar'
                : ($totalBayar >= $tagihan->nominal ? 'lunas' : 'cicilan'),
        ]);
    }
}
