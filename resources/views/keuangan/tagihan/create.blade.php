<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-bold">Buat Tagihan</h1></x-slot>
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('tagihan.store') }}" class="grid gap-4">
            @csrf
            <label class="grid gap-1 text-sm font-bold">Mode
                <select name="mode" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="siswa">Per Siswa</option><option value="kelas">Per Rombel</option></select>
            </label>
            <div class="grid gap-4 md:grid-cols-2">
                <select name="id_siswa" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih siswa</option>@foreach($siswa as $s)<option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>@endforeach</select>
                <select name="id_kelas" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih kelas</option>@foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach</select>
            </div>
            <select name="id_jenis_tagihan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">@foreach($jenis as $j)<option value="{{ $j->id }}">{{ $j->nama_tagihan }}</option>@endforeach</select>
            <div class="grid gap-4 md:grid-cols-2">
                <input type="number" name="nominal" placeholder="Nominal" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
                <input type="date" name="periode_bulan" title="Periode bulan SPP/tagihan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <input type="date" name="tanggal_tagihan" value="{{ now()->toDateString() }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <input type="date" name="jatuh_tempo" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            </div>
            <textarea name="keterangan" placeholder="Keterangan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"></textarea>
            <div class="flex justify-end"><button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Simpan</button></div>
        </form>
    </div>
</x-app-layout>
