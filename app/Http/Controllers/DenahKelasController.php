<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DenahKelas;
use App\Models\DenahKelasItem;
use App\Models\Kelas;
use App\Models\SiswaKelas;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class DenahKelasController extends Controller
{
    public function index()
    {
        $query = DenahKelas::with('kelas')->latest();
        if (auth()->user()->role === 'guru') {
            $kelasIds = WaliKelas::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)->where('status_aktif', true)->pluck('id_kelas');
            $query->whereIn('id_kelas', $kelasIds);
        }

        return view('denah.index', ['data' => $query->paginate(12)]);
    }

    public function show(string $id)
    {
        $denah = DenahKelas::with(['kelas', 'items.siswa'])->findOrFail($id);
        $this->authorizeDenah($denah->id_kelas);

        return view('denah.show', [
            'denah' => $denah,
            'siswa' => SiswaKelas::with('siswa')->where('id_kelas', $denah->id_kelas)->where('status_aktif', true)->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('denah.create', [
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kelas' => ['required', 'exists:kelas,id'],
            'nama_denah' => ['required', 'string', 'max:100'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
        ]);
        $this->authorizeDenah((int) $validated['id_kelas']);
        $validated['id_tenaga_pendidik'] = auth()->user()->id_tenaga_pendidik;
        $validated['status_aktif'] = true;
        $denah = DenahKelas::create($validated);

        $students = SiswaKelas::where('id_kelas', $denah->id_kelas)->where('status_aktif', true)->limit(40)->get();
        foreach ($students as $i => $row) {
            DenahKelasItem::create([
                'id_denah' => $denah->id,
                'tipe_item' => 'meja',
                'posisi_x' => 24 + (($i % 4) * 150),
                'posisi_y' => 80 + (intdiv($i, 4) * 92),
                'id_siswa' => $row->id_siswa,
                'label' => 'Meja '.($i + 1),
            ]);
        }
        AuditLog::catat('create', 'denah_kelas', (string) $denah->id, null, $denah->toArray());

        return redirect()->route('denah.show', $denah->id)->with('success', 'Denah kelas berhasil dibuat.');
    }

    public function save(Request $request, string $id)
    {
        $denah = DenahKelas::findOrFail($id);
        $this->authorizeDenah($denah->id_kelas);
        $items = $request->validate(['items' => ['required', 'array']])['items'];

        foreach ($items as $item) {
            DenahKelasItem::where('id_denah', $denah->id)->where('id', $item['id'] ?? 0)->update([
                'posisi_x' => (int) ($item['x'] ?? 0),
                'posisi_y' => (int) ($item['y'] ?? 0),
            ]);
        }
        AuditLog::catat('update', 'denah_kelas', (string) $denah->id, null, ['items' => count($items)]);

        return response()->json(['ok' => true]);
    }

    private function authorizeDenah(int $kelasId): void
    {
        if (auth()->user()->role === 'operator') {
            return;
        }
        $allowed = WaliKelas::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)
            ->where('id_kelas', $kelasId)
            ->where('status_aktif', true)
            ->exists();
        abort_unless($allowed, 403, 'Hanya wali kelas aktif yang dapat mengelola denah ini.');
    }
}
