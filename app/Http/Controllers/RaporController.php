<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CatatanRapor;
use App\Models\GuruMataPelajaran;
use App\Models\JenisNilai;
use App\Models\NilaiSiswa;
use App\Models\Rapor;
use App\Models\SiswaKelas;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $kelasId = $this->kelasWaliId();
        $query = Rapor::with(['siswa', 'kelas', 'catatan'])->latest();
        if ($kelasId) {
            $query->where('id_kelas', $kelasId);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('rapor.index', ['data' => $query->paginate(15)]);
    }

    public function generate(Request $request)
    {
        $kelasId = $this->kelasWaliId();
        abort_unless($kelasId || auth()->user()->role === 'operator', 403);
        $validated = $request->validate([
            'id_kelas' => ['nullable', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
        ]);
        $targetKelas = $kelasId ?: $validated['id_kelas'];
        $students = SiswaKelas::where('id_kelas', $targetKelas)->where('status_aktif', true)->get();

        foreach ($students as $student) {
            Rapor::firstOrCreate([
                'id_siswa' => $student->id_siswa,
                'id_kelas' => $targetKelas,
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'semester' => $validated['semester'],
            ], ['status' => 'draft']);
        }
        AuditLog::catat('generate', 'rapor', (string) $targetKelas, null, $validated);

        return back()->with('success', 'Rapor kelas berhasil digenerate.');
    }

    public function show(string $id)
    {
        $rapor = Rapor::with(['siswa', 'kelas', 'catatan'])->findOrFail($id);
        $this->authorizeRapor($rapor->id_kelas);

        return view('rapor.show', [
            'rapor' => $rapor,
            'nilai' => NilaiSiswa::with(['mataPelajaran', 'jenisNilai'])
                ->where('id_siswa', $rapor->id_siswa)
                ->where('id_kelas', $rapor->id_kelas)
                ->where('tahun_ajaran', $rapor->tahun_ajaran)
                ->where('semester', $rapor->semester)
                ->get(),
            'missing' => $this->missingCount($rapor),
        ]);
    }

    public function note(Request $request, string $id)
    {
        $rapor = Rapor::findOrFail($id);
        $this->authorizeRapor($rapor->id_kelas);
        $validated = $request->validate(['catatan' => ['nullable', 'string']]);
        CatatanRapor::updateOrCreate(
            ['id_rapor' => $rapor->id],
            ['id_tenaga_pendidik' => auth()->user()->id_tenaga_pendidik, 'catatan' => $validated['catatan']]
        );
        AuditLog::catat('update', 'catatan_rapor', (string) $rapor->id, null, $validated);

        return back()->with('success', 'Catatan rapor disimpan.');
    }

    public function finalize(string $id)
    {
        $rapor = Rapor::findOrFail($id);
        $this->authorizeRapor($rapor->id_kelas);
        if ($this->missingCount($rapor) > 0) {
            return back()->with('error', 'Rapor belum bisa final karena nilai wajib belum lengkap.');
        }

        $before = $rapor->toArray();
        $rapor->update(['status' => 'final', 'finalized_at' => now()]);
        NilaiSiswa::where('id_siswa', $rapor->id_siswa)
            ->where('id_kelas', $rapor->id_kelas)
            ->where('tahun_ajaran', $rapor->tahun_ajaran)
            ->where('semester', $rapor->semester)
            ->update(['status' => 'locked', 'locked_at' => now()]);
        AuditLog::catat('finalize', 'rapor', (string) $rapor->id, $before, $rapor->fresh()->toArray());

        return back()->with('success', 'Rapor berhasil difinalkan.');
    }

    private function missingCount(Rapor $rapor): int
    {
        $mapelIds = GuruMataPelajaran::where('id_kelas', $rapor->id_kelas)->where('status_aktif', true)->pluck('id_mata_pelajaran');
        $jenisIds = JenisNilai::where('status_aktif', true)->pluck('id');
        $expected = $mapelIds->count() * $jenisIds->count();
        $actual = NilaiSiswa::where('id_siswa', $rapor->id_siswa)
            ->where('id_kelas', $rapor->id_kelas)
            ->where('tahun_ajaran', $rapor->tahun_ajaran)
            ->where('semester', $rapor->semester)
            ->whereIn('id_mata_pelajaran', $mapelIds)
            ->whereIn('id_jenis_nilai', $jenisIds)
            ->whereIn('status', ['submitted', 'locked'])
            ->count();

        return max(0, $expected - $actual);
    }

    private function kelasWaliId(): ?int
    {
        return WaliKelas::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)
            ->where('status_aktif', true)
            ->value('id_kelas');
    }

    private function authorizeRapor(int $kelasId): void
    {
        if (in_array(auth()->user()->role, ['operator', 'kepsek'], true)) {
            return;
        }
        abort_unless($this->kelasWaliId() === $kelasId, 403);
    }
}
