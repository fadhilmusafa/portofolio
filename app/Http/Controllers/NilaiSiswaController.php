<?php

namespace App\Http\Controllers;

use App\Models\JenisNilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiSiswa;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\AuditLog;
use App\Models\GuruMataPelajaran;
use App\Models\TenagaPendidik;
use Illuminate\Http\Request;

class NilaiSiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = NilaiSiswa::with(['siswa', 'kelas', 'mataPelajaran', 'jenisNilai', 'guru'])
            ->when($request->filled('id_kelas'), fn ($q) => $q->where('id_kelas', $request->id_kelas))
            ->when($request->filled('id_mata_pelajaran'), fn ($q) => $q->where('id_mata_pelajaran', $request->id_mata_pelajaran))
            ->when($request->filled('tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $request->tahun_ajaran))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->semester))
            ->latest();

        if (auth()->user()->role === 'guru') {
            $query->where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik);
        }

        $data = $query->paginate(15)->withQueryString();
        $rataRata = (clone $query)->avg('nilai');

        return view('nilai.index', [
            'data' => $data,
            'rataRata' => $rataRata,
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
            'mapelList' => MataPelajaran::orderBy('nama_mapel')->get(),
        ]);
    }

    public function create()
    {
        return view('nilai.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateNilai($request);

        $this->authorizeGuruAssignment($validated);

        $nilai = NilaiSiswa::updateOrCreate(
            [
                'id_siswa' => $validated['id_siswa'],
                'id_kelas' => $validated['id_kelas'],
                'id_mata_pelajaran' => $validated['id_mata_pelajaran'],
                'id_jenis_nilai' => $validated['id_jenis_nilai'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'semester' => $validated['semester'],
            ],
            [
                'id_tenaga_pendidik' => $validated['id_tenaga_pendidik'],
                'nilai' => $validated['nilai'],
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => 'draft',
            ]
        );
        AuditLog::catat('upsert', 'nilai_siswa', (string) $nilai->id, null, $nilai->fresh()->toArray());

        return redirect()->route('nilai.index')->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function edit(string $id)
    {
        return view('nilai.edit', array_merge($this->formData(), [
            'nilai' => NilaiSiswa::findOrFail($id),
        ]));
    }

    public function update(Request $request, string $id)
    {
        $nilai = NilaiSiswa::findOrFail($id);
        abort_if($nilai->status === 'locked' || ($nilai->status === 'submitted' && auth()->user()->role !== 'operator'), 403, 'Nilai sudah dikirim atau terkunci.');
        $validated = $this->validateNilai($request);
        $this->authorizeGuruAssignment($validated);
        $before = $nilai->toArray();
        $nilai->update($validated);
        AuditLog::catat('update', 'nilai_siswa', (string) $nilai->id, $before, $nilai->fresh()->toArray());

        return redirect()->route('nilai.index')->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $nilai = NilaiSiswa::findOrFail($id);
        abort_if($nilai->status === 'locked', 403, 'Nilai terkunci tidak dapat dihapus.');
        $before = $nilai->toArray();
        $nilai->delete();
        AuditLog::catat('delete', 'nilai_siswa', (string) $id, $before, null);

        return redirect()->route('nilai.index')->with('success', 'Nilai siswa berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'siswa' => $this->availableStudents(),
            'kelas' => $this->availableClasses(),
            'mapel' => $this->availableSubjects(),
            'jenisNilai' => JenisNilai::where('status_aktif', true)->orderBy('nama_jenis')->get(),
            'guru' => auth()->user()->role === 'guru'
                ? TenagaPendidik::where('id', auth()->user()->id_tenaga_pendidik)->get()
                : TenagaPendidik::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
        ];
    }

    private function validateNilai(Request $request): array
    {
        return $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id'],
            'id_jenis_nilai' => ['required', 'exists:jenis_nilai,id'],
            'id_tenaga_pendidik' => ['required', 'exists:tenaga_pendidik,id'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }

    public function submit(string $id)
    {
        $nilai = NilaiSiswa::findOrFail($id);
        abort_if($nilai->status === 'locked', 403);
        $this->authorizeGuruAssignment($nilai->toArray());
        $before = $nilai->toArray();
        $nilai->update(['status' => 'submitted', 'submitted_at' => now()]);
        AuditLog::catat('submit', 'nilai_siswa', (string) $nilai->id, $before, $nilai->fresh()->toArray());

        return back()->with('success', 'Nilai berhasil disubmit.');
    }

    public function lock(string $id)
    {
        abort_unless(auth()->user()->role === 'operator', 403);
        $nilai = NilaiSiswa::findOrFail($id);
        $before = $nilai->toArray();
        $nilai->update(['status' => 'locked', 'locked_at' => now()]);
        AuditLog::catat('lock', 'nilai_siswa', (string) $nilai->id, $before, $nilai->fresh()->toArray());

        return back()->with('success', 'Nilai dikunci.');
    }

    public function reopen(string $id)
    {
        abort_unless(auth()->user()->role === 'operator', 403);
        $nilai = NilaiSiswa::findOrFail($id);
        $before = $nilai->toArray();
        $nilai->update(['status' => 'draft', 'locked_at' => null]);
        AuditLog::catat('reopen', 'nilai_siswa', (string) $nilai->id, $before, $nilai->fresh()->toArray());

        return back()->with('success', 'Nilai dibuka kembali.');
    }

    private function authorizeGuruAssignment(array $data): void
    {
        if (auth()->user()->role !== 'guru') {
            return;
        }
        abort_unless((int) ($data['id_tenaga_pendidik'] ?? 0) === (int) auth()->user()->id_tenaga_pendidik, 403);
        $allowed = GuruMataPelajaran::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)
            ->where('id_kelas', $data['id_kelas'])
            ->where('id_mata_pelajaran', $data['id_mata_pelajaran'])
            ->where('status_aktif', true)
            ->exists();
        abort_unless($allowed, 403, 'Guru hanya boleh menginput nilai sesuai mapel dan rombel yang diampu.');
    }

    private function availableClasses()
    {
        if (auth()->user()->role !== 'guru') {
            return Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get();
        }
        $ids = GuruMataPelajaran::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)->where('status_aktif', true)->pluck('id_kelas');
        return Kelas::whereIn('id', $ids)->orderBy('nama_kelas')->get();
    }

    private function availableSubjects()
    {
        if (auth()->user()->role !== 'guru') {
            return MataPelajaran::where('status_aktif', true)->orderBy('nama_mapel')->get();
        }
        $ids = GuruMataPelajaran::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)->where('status_aktif', true)->pluck('id_mata_pelajaran');
        return MataPelajaran::whereIn('id', $ids)->orderBy('nama_mapel')->get();
    }

    private function availableStudents()
    {
        if (auth()->user()->role !== 'guru') {
            return Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->get();
        }
        $kelasIds = GuruMataPelajaran::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)->where('status_aktif', true)->pluck('id_kelas');
        $siswaIds = SiswaKelas::whereIn('id_kelas', $kelasIds)->where('status_aktif', true)->pluck('id_siswa');
        return Siswa::whereIn('id', $siswaIds)->orderBy('nama_lengkap')->get();
    }
}
