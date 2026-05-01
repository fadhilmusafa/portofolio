<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SemesterAkademik;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class SemesterAkademikController extends Controller
{
    public function index()
    {
        return view('semester.index', [
            'data' => SemesterAkademik::with('tahunAjaran')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('semester.create', ['tahunAjaran' => TahunAjaran::orderByDesc('status_aktif')->orderByDesc('id')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        if ($validated['status_aktif']) {
            SemesterAkademik::where('id_tahun_ajaran', $validated['id_tahun_ajaran'])->update(['status_aktif' => false]);
        }
        $semester = SemesterAkademik::create($validated);
        AuditLog::catat('create', 'semester', (string) $semester->id, null, $semester->toArray());

        return redirect()->route('semester.index')->with('success', 'Semester berhasil disimpan.');
    }

    public function edit(string $id)
    {
        return view('semester.edit', [
            'semester' => SemesterAkademik::findOrFail($id),
            'tahunAjaran' => TahunAjaran::orderByDesc('status_aktif')->orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $semester = SemesterAkademik::findOrFail($id);
        $before = $semester->toArray();
        $validated = $this->validated($request);
        if ($validated['status_aktif']) {
            SemesterAkademik::where('id_tahun_ajaran', $validated['id_tahun_ajaran'])->whereKeyNot($semester->id)->update(['status_aktif' => false]);
        }
        $semester->update($validated);
        AuditLog::catat('update', 'semester', (string) $semester->id, $before, $semester->fresh()->toArray());

        return redirect()->route('semester.index')->with('success', 'Semester berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'id_tahun_ajaran' => ['required', 'exists:tahun_ajaran,id'],
            'nama' => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);
        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
