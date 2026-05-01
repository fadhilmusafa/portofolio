<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-bold">Edit Tagihan</h1></x-slot>
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('tagihan.update', $tagihan->id) }}" class="grid gap-4 md:grid-cols-2">
            @csrf @method('PUT')
            <label class="grid gap-1 text-sm font-bold">Siswa
                <select name="id_siswa" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @foreach($siswa as $row)<option value="{{ $row->id }}" @selected($tagihan->id_siswa === $row->id)>{{ $row->nama_lengkap }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-1 text-sm font-bold">Kelas
                <select name="id_kelas" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <option value="">-</option>
                    @foreach($kelas as $row)<option value="{{ $row->id }}" @selected($tagihan->id_kelas === $row->id)>{{ $row->nama_kelas }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-1 text-sm font-bold">Jenis Tagihan
                <select name="id_jenis_tagihan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @foreach($jenis as $row)<option value="{{ $row->id }}" @selected($tagihan->id_jenis_tagihan === $row->id)>{{ $row->nama_tagihan }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-1 text-sm font-bold">Periode Bulan
                <input type="date" name="periode_bulan" value="{{ optional($tagihan->periode_bulan)->format('Y-m-d') }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </label>
            <label class="grid gap-1 text-sm font-bold">Nominal
                <input type="number" name="nominal" value="{{ (int) $tagihan->nominal }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </label>
            <label class="grid gap-1 text-sm font-bold">Tanggal Tagihan
                <input type="date" name="tanggal_tagihan" value="{{ optional($tagihan->tanggal_tagihan)->format('Y-m-d') }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </label>
            <label class="grid gap-1 text-sm font-bold">Jatuh Tempo
                <input type="date" name="jatuh_tempo" value="{{ optional($tagihan->jatuh_tempo)->format('Y-m-d') }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </label>
            <label class="grid gap-1 text-sm font-bold md:col-span-2">Keterangan
                <textarea name="keterangan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">{{ $tagihan->keterangan }}</textarea>
            </label>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('tagihan.index') }}" class="rounded-xl px-4 py-2 font-bold text-slate-600 dark:text-slate-300">Batal</a>
                <button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
