<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GuruMataPelajaranController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TenagaPendidikController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\SiswaKelasController;
use App\Http\Controllers\NilaiSiswaController;
use App\Http\Controllers\RosterController;
use App\Http\Controllers\TenagaKependidikanController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\SemesterAkademikController;
use App\Http\Controllers\WaliDashboardController;
use App\Http\Controllers\DenahKelasController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\JenisTagihanController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\RankingController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('auth.login');
});

Route::middleware(['auth'])->group(function () {

    // Semua role login
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/roster', [RosterController::class, 'index'])->name('roster.index');
    Route::get('/roster/live', fn () => view('roster.live'))->name('roster.live');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | SISWA — semua role boleh melihat
    |--------------------------------------------------------------------------
    | Pembatasan tambah/edit/hapus dilakukan di SiswaController.
    */
    Route::resource('siswa', SiswaController::class);

    /*
    |--------------------------------------------------------------------------
    | OPERATOR ONLY — CRUD master data
    |--------------------------------------------------------------------------
    */
Route::middleware(['role:operator,kepsek'])->group(function () {
    Route::get('/wali-kelas', [WaliKelasController::class, 'index'])->name('wali-kelas.index');
});

Route::middleware(['role:operator'])->group(function () {
    Route::resource('tenaga-pendidik', TenagaPendidikController::class);
    Route::resource('tenaga-kependidikan', TenagaKependidikanController::class)->except(['show']);
    Route::resource('tahun-ajaran', TahunAjaranController::class)->except(['show', 'destroy']);
    Route::resource('semester', SemesterAkademikController::class)->except(['show', 'destroy']);
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa-kelas', SiswaKelasController::class)->except(['show']);
    Route::resource('wali-kelas', WaliKelasController::class)->except(['index', 'show']);
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::resource('guru-mapel', GuruMataPelajaranController::class);
    Route::resource('roster', RosterController::class)->except(['index', 'show']);
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
});

Route::middleware(['role:operator,guru,kepsek'])->group(function () {
    Route::resource('nilai', NilaiSiswaController::class)->except(['show']);
    Route::post('/nilai/{nilai}/submit', [NilaiSiswaController::class, 'submit'])->name('nilai.submit');
    Route::post('/nilai/{nilai}/lock', [NilaiSiswaController::class, 'lock'])->name('nilai.lock');
    Route::post('/nilai/{nilai}/reopen', [NilaiSiswaController::class, 'reopen'])->name('nilai.reopen');
    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::middleware(['role:operator,guru,kepsek'])->group(function () {
    Route::get('/wali/dashboard', [WaliDashboardController::class, 'index'])->name('wali.dashboard');
    Route::resource('denah', DenahKelasController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/denah/{denah}/save', [DenahKelasController::class, 'save'])->name('denah.save');
    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::post('/rapor/generate', [RaporController::class, 'generate'])->name('rapor.generate');
    Route::get('/rapor/{rapor}', [RaporController::class, 'show'])->name('rapor.show');
    Route::get('/rapor/{rapor}/download', [RaporController::class, 'download'])->name('rapor.download');
    Route::post('/rapor/{rapor}/note', [RaporController::class, 'note'])->name('rapor.note');
    Route::post('/rapor/{rapor}/sign', [RaporController::class, 'sign'])->name('rapor.sign');
    Route::post('/rapor/{rapor}/finalize', [RaporController::class, 'finalize'])->name('rapor.finalize');
});

Route::middleware(['role:operator,bendahara'])->group(function () {
    Route::resource('jenis-tagihan', JenisTagihanController::class)->except(['show', 'destroy']);
    Route::get('/spp', [TagihanController::class, 'spp'])->name('spp.index');
    Route::resource('tagihan', TagihanController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'receipt'])->name('pembayaran.receipt');
    Route::resource('pembayaran', PembayaranController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

 /*
|--------------------------------------------------------------------------
| LAPORAN ABSENSI — operator, guru, kepsek
|--------------------------------------------------------------------------
*/
Route::middleware(['role:operator,guru,kepsek'])->group(function () {
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])
        ->name('absensi.rekap');

    Route::get('/absensi/dashboard', [AbsensiController::class, 'dashboard'])
        ->name('absensi.dashboard');

    Route::get('/absensi/export/excel', [AbsensiController::class, 'export'])
        ->name('absensi.export');

    Route::get('/absensi/export/raport', [AbsensiController::class, 'exportRaport'])
        ->name('absensi.export.raport');

    Route::get('/absensi/siswa/{id}', [AbsensiController::class, 'rekapSiswa'])
        ->name('absensi.rekap.siswa');
});

/*
|--------------------------------------------------------------------------
| ABSENSI INPUT — operator dan guru
|--------------------------------------------------------------------------
*/
Route::middleware(['role:operator,guru'])->group(function () {
    Route::get('/absensi', [AbsensiController::class, 'pilihKelas'])
        ->name('absensi.pilih');

    // TARUH PALING BAWAH
    Route::get('/absensi/{id_kelas}', [AbsensiController::class, 'form'])
        ->name('absensi.form');

    Route::post('/absensi/simpan', [AbsensiController::class, 'simpan'])
        ->name('absensi.simpan');
});
});

require __DIR__.'/auth.php';
