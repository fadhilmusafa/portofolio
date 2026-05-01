<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        return view('tahun_ajaran.index', [
            'data' => TahunAjaran::latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        if ($validated['status_aktif']) {
            TahunAjaran::query()->update(['status_aktif' => false]);
        }
        $tahun = TahunAjaran::create($validated);
        AuditLog::catat('create', 'tahun_ajaran', (string) $tahun->id, null, $tahun->toArray());

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil disimpan.');
    }

    public function edit(string $id)
    {
        return view('tahun_ajaran.edit', ['tahunAjaran' => TahunAjaran::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        $before = $tahun->toArray();
        $validated = $this->validated($request);
        if ($validated['status_aktif']) {
            TahunAjaran::whereKeyNot($tahun->id)->update(['status_aktif' => false]);
        }
        $tahun->update($validated);
        AuditLog::catat('update', 'tahun_ajaran', (string) $tahun->id, $before, $tahun->fresh()->toArray());

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:20'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);
        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
