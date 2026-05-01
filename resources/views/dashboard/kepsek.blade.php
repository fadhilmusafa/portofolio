<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Dashboard Kepala Sekolah</h1>
            <p class="text-sm text-slate-500">Monitoring ringkas akademik, absensi, nilai, dan wali kelas.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @include('dashboard.partials.profile-card')

        <section class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach([
                ['label' => 'Siswa', 'value' => $data['total_siswa']],
                ['label' => 'Guru', 'value' => $data['total_guru']],
                ['label' => 'Rombel', 'value' => $data['total_kelas']],
                ['label' => 'Wali Aktif', 'value' => $data['total_wali_kelas']],
            ] as $card)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $card['label'] }}</p>
                    <p class="mt-2 text-3xl font-black">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="grid grid-cols-1 gap-3 md:grid-cols-3">
            <a href="{{ route('absensi.rekap') }}" class="rounded-2xl border border-slate-200 bg-white p-5 font-bold shadow-sm dark:border-slate-800 dark:bg-slate-900">Monitoring Absensi</a>
            <a href="{{ route('nilai.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 font-bold shadow-sm dark:border-slate-800 dark:bg-slate-900">Monitoring Nilai</a>
            <a href="{{ route('wali-kelas.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 font-bold shadow-sm dark:border-slate-800 dark:bg-slate-900">Daftar Wali Kelas</a>
        </section>
    </div>
</x-app-layout>
