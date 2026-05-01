<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Dashboard Wali Kelas</h1><p class="text-sm text-slate-500">{{ $wali?->kelas?->nama_kelas ?? 'Belum ada kelas wali aktif' }}</p></div></x-slot>
    @include('shared.flash')
    <div class="space-y-5">
        @include('dashboard.partials.profile-card')
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Siswa</p><p class="text-3xl font-black">{{ $siswa->count() }}</p></div>
            <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Absensi Bulan Ini</p><p class="text-3xl font-black">{{ $absensiBulanIni }}</p></div>
            <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Nilai Masuk</p><p class="text-3xl font-black">{{ $actualNilai }}/{{ $expectedNilai }}</p></div>
            <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Status Nilai</p><p class="text-xl font-black {{ $nilaiLengkap ? 'text-emerald-600' : 'text-amber-600' }}">{{ $nilaiLengkap ? 'Lengkap' : 'Belum Lengkap' }}</p></div>
        </div>
        <div class="grid gap-3 md:grid-cols-4">
            <a href="{{ route('denah.index') }}" class="rounded-2xl border bg-white p-5 font-bold dark:border-slate-800 dark:bg-slate-900">Denah Tempat Duduk</a>
            <a href="{{ route('rapor.index') }}" class="rounded-2xl border bg-white p-5 font-bold dark:border-slate-800 dark:bg-slate-900">Rapor Kelas</a>
            <a href="{{ route('nilai.index') }}" class="rounded-2xl border bg-white p-5 font-bold dark:border-slate-800 dark:bg-slate-900">Rekap Nilai</a>
            <a href="{{ route('absensi.rekap') }}" class="rounded-2xl border bg-white p-5 font-bold dark:border-slate-800 dark:bg-slate-900">Absensi Kelas</a>
        </div>
    </div>
</x-app-layout>
