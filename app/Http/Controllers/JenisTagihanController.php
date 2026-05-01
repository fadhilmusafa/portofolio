<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\JenisTagihan;
use Illuminate\Http\Request;

class JenisTagihanController extends Controller
{
    public function index()
    {
        return view('keuangan.jenis.index', ['data' => JenisTagihan::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('keuangan.jenis.create');
    }

    public function store(Request $request)
    {
        $jenis = JenisTagihan::create($this->validated($request));
        AuditLog::catat('create', 'jenis_tagihan', (string) $jenis->id, null, $jenis->toArray());

        return redirect()->route('jenis-tagihan.index')->with('success', 'Jenis tagihan disimpan.');
    }

    public function edit(string $id)
    {
        return view('keuangan.jenis.edit', ['jenis' => JenisTagihan::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $jenis = JenisTagihan::findOrFail($id);
        $before = $jenis->toArray();
        $jenis->update($this->validated($request));
        AuditLog::catat('update', 'jenis_tagihan', (string) $jenis->id, $before, $jenis->fresh()->toArray());

        return redirect()->route('jenis-tagihan.index')->with('success', 'Jenis tagihan diperbarui.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama_tagihan' => ['required', 'string', 'max:100'],
            'nominal_default' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);
        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
