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
        $denah = DenahKelas::with(['kelas', 'items.siswa', 'items.siswaKedua'])->findOrFail($id);
        $this->authorizeDenah($denah->id_kelas);
        $this->ensureAllStudentsAssigned($denah);
        $denah->load(['kelas', 'items.siswa', 'items.siswaKedua']);

        return view('denah.show', [
            'denah' => $denah,
            'siswa' => SiswaKelas::with('siswa')->where('id_kelas', $denah->id_kelas)->where('status_aktif', true)->get(),
        ]);
    }

    public function create(Request $request)
    {
        abort_if(auth()->user()->role === 'kepsek', 403);

        return view('denah.create', [
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role === 'kepsek', 403);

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

        $students = SiswaKelas::where('id_kelas', $denah->id_kelas)->where('status_aktif', true)->get()->values();
        foreach ($students->chunk(2)->values() as $i => $pair) {
            $pair = $pair->values();
            DenahKelasItem::create([
                'id_denah' => $denah->id,
                'tipe_item' => 'meja',
                'posisi_x' => 24 + (($i % 4) * 170),
                'posisi_y' => 80 + (intdiv($i, 4) * 92),
                'lebar' => 148,
                'tinggi' => 76,
                'id_siswa' => $pair->get(0)?->id_siswa,
                'id_siswa_2' => $pair->get(1)?->id_siswa,
                'label' => 'Meja '.($i + 1),
            ]);
        }
        AuditLog::catat('create', 'denah_kelas', (string) $denah->id, null, $denah->toArray());

        return redirect()->route('denah.show', $denah->id)->with('success', 'Denah kelas berhasil dibuat.');
    }

    public function save(Request $request, string $id)
    {
        abort_if(auth()->user()->role === 'kepsek', 403);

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
        if (in_array(auth()->user()->role, ['operator', 'kepsek'], true)) {
            return;
        }
        $allowed = WaliKelas::where('id_tenaga_pendidik', auth()->user()->id_tenaga_pendidik)
            ->where('id_kelas', $kelasId)
            ->where('status_aktif', true)
            ->exists();
        abort_unless($allowed, 403, 'Hanya wali kelas aktif yang dapat mengelola denah ini.');
    }

    private function ensureAllStudentsAssigned(DenahKelas $denah): void
    {
        $studentIds = SiswaKelas::where('id_kelas', $denah->id_kelas)
            ->where('status_aktif', true)
            ->orderBy('id')
            ->pluck('id_siswa')
            ->values();

        $assigned = DenahKelasItem::where('id_denah', $denah->id)
            ->where('tipe_item', 'meja')
            ->get(['id_siswa', 'id_siswa_2'])
            ->flatMap(fn ($item) => [$item->id_siswa, $item->id_siswa_2])
            ->filter()
            ->unique()
            ->values();

        $missing = $studentIds->diff($assigned)->values();
        if ($missing->isEmpty()) {
            return;
        }

        $desks = DenahKelasItem::where('id_denah', $denah->id)
            ->where('tipe_item', 'meja')
            ->orderBy('id')
            ->get();

        foreach ($desks as $desk) {
            if ($missing->isEmpty()) {
                break;
            }

            if (!$desk->id_siswa) {
                $desk->id_siswa = $missing->shift();
            }

            if (!$desk->id_siswa_2 && $missing->isNotEmpty()) {
                $desk->id_siswa_2 = $missing->shift();
            }

            $desk->save();
        }

        $startIndex = $desks->count();
        foreach ($missing->chunk(2)->values() as $index => $pair) {
            $pair = $pair->values();
            $seatIndex = $startIndex + $index;
            DenahKelasItem::create([
                'id_denah' => $denah->id,
                'tipe_item' => 'meja',
                'posisi_x' => 120 + (($seatIndex % 4) * 170),
                'posisi_y' => 110 + (intdiv($seatIndex, 4) * 96),
                'lebar' => 148,
                'tinggi' => 76,
                'id_siswa' => $pair->get(0),
                'id_siswa_2' => $pair->get(1),
                'label' => 'Meja '.($seatIndex + 1),
            ]);
        }
    }
}
