<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        return view('keuangan.pembayaran.index', [
            'data' => Pembayaran::with('tagihan.siswa')->latest()->paginate(15),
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

        $totalBayar = Pembayaran::where('id_tagihan', $tagihan->id)->sum('nominal_bayar');
        $tagihan->update([
            'total_bayar' => $totalBayar,
            'status' => $totalBayar >= $tagihan->nominal ? 'lunas' : 'cicilan',
        ]);
        AuditLog::catat('create', 'pembayaran', (string) $payment->id, null, $payment->toArray());

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil disimpan.');
    }
}
