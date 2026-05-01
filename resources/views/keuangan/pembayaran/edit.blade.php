<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-bold">Edit Pembayaran</h1></x-slot>
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('pembayaran.update', $pembayaran->id) }}" class="grid gap-4">
            @csrf @method('PUT')
            <select name="id_tagihan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                @foreach($tagihan as $t)
                    <option value="{{ $t->id }}" @selected($pembayaran->id_tagihan === $t->id)>{{ $t->siswa->nama_lengkap ?? '-' }} - {{ $t->jenisTagihan->nama_tagihan ?? '-' }} {{ optional($t->periode_bulan)->translatedFormat('M Y') }}</option>
                @endforeach
            </select>
            <div class="grid gap-4 md:grid-cols-2">
                <input type="date" name="tanggal_bayar" value="{{ $pembayaran->tanggal_bayar }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <input type="number" name="nominal_bayar" value="{{ (int) $pembayaran->nominal_bayar }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
            </div>
            <input name="metode" value="{{ $pembayaran->metode }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            <textarea name="keterangan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ $pembayaran->keterangan }}</textarea>
            <div class="flex justify-end gap-2">
                <a href="{{ route('pembayaran.index') }}" class="rounded-xl px-4 py-2 font-bold text-slate-600 dark:text-slate-300">Batal</a>
                <button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
