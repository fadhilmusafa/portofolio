<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        return view('keuangan.pembayaran.index', [
            'data' => Pembayaran::with(['tagihan.siswa', 'tagihan.jenisTagihan'])
                ->when($request->filled('bulan'), fn ($q) => $q->whereHas('tagihan', fn ($tagihan) => $tagihan->whereMonth('periode_bulan', substr($request->bulan, 5, 2))->whereYear('periode_bulan', substr($request->bulan, 0, 4))))
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create()
    {
        return view('keuangan.pembayaran.create', [
            'tagihan' => Tagihan::with(['siswa', 'jenisTagihan'])->whereIn('status', ['belum_bayar', 'cicilan'])->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tagihan' => ['required', 'exists:tagihan,id'],
            'tanggal_bayar' => ['required', 'date'],
            'nominal_bayar' => ['required', 'numeric', 'min:1'],
            'metode' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $tagihan = Tagihan::findOrFail($validated['id_tagihan']);
        $validated['id_pengguna'] = auth()->id();
        $validated['nomor_kwitansi'] = 'KWT-'.now()->format('YmdHis').'-'.$tagihan->id;
        $payment = Pembayaran::create($validated);

        $this->refreshTagihan($tagihan);
        AuditLog::catat('create', 'pembayaran', (string) $payment->id, null, $payment->toArray());

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('keuangan.pembayaran.edit', [
            'pembayaran' => $pembayaran->load('tagihan.siswa', 'tagihan.jenisTagihan'),
            'tagihan' => Tagihan::with(['siswa', 'jenisTagihan'])->orderByDesc('id')->limit(500)->get(),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'id_tagihan' => ['required', 'exists:tagihan,id'],
            'tanggal_bayar' => ['required', 'date'],
            'nominal_bayar' => ['required', 'numeric', 'min:1'],
            'metode' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $before = $pembayaran->toArray();
        $oldTagihan = $pembayaran->tagihan;
        $pembayaran->update($validated);
        $this->refreshTagihan($oldTagihan);
        $this->refreshTagihan($pembayaran->fresh()->tagihan);
        AuditLog::catat('update', 'pembayaran', (string) $pembayaran->id, $before, $pembayaran->fresh()->toArray());

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function receipt(Pembayaran $pembayaran)
    {
        $pembayaran->load(['tagihan.siswa', 'tagihan.kelas', 'tagihan.jenisTagihan']);
        $filename = 'bukti-pembayaran-'.Str::slug($pembayaran->nomor_kwitansi ?: $pembayaran->id).'.html';
        $html = view('keuangan.pembayaran.receipt', compact('pembayaran'))->render();

        return response()->streamDownload(fn () => print($html), $filename, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    private function refreshTagihan(?Tagihan $tagihan): void
    {
        if (!$tagihan) {
            return;
        }

        $totalBayar = Pembayaran::where('id_tagihan', $tagihan->id)->sum('nominal_bayar');
        $tagihan->update([
            'total_bayar' => $totalBayar,
            'status' => $totalBayar <= 0
                ? 'belum_bayar'
                : ($totalBayar >= $tagihan->nominal ? 'lunas' : 'cicilan'),
        ]);
    }
}
