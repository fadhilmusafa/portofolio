<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Dashboard Admin</h1>
            <p class="text-sm text-slate-500">Ringkasan operasional akademik dan administrasi SISKA.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @include('dashboard.partials.profile-card')

        <section class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
            @foreach([
                ['label' => 'Siswa', 'value' => $data['total_siswa']],
                ['label' => 'Rombel', 'value' => $data['total_kelas']],
                ['label' => 'Guru', 'value' => $data['total_guru']],
                ['label' => 'Tendik', 'value' => $data['total_tendik']],
                ['label' => 'Wali Kelas', 'value' => $data['total_wali_kelas']],
                ['label' => 'Absensi Hari Ini', 'value' => $data['absensi_hari_ini']],
            ] as $card)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $card['label'] }}</p>
                    <p class="mt-2 text-3xl font-black text-slate-900 dark:text-white">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-900 dark:text-white">Akses Cepat</h2>
                    <p class="text-sm text-slate-500">Modul prioritas untuk setup SISKA v1.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['label' => 'Kelola Siswa', 'route' => 'siswa.index', 'desc' => 'Identitas dan status siswa'],
                    ['label' => 'Siswa per Rombel', 'route' => 'siswa-kelas.index', 'desc' => 'Penempatan siswa per periode'],
                    ['label' => 'Wali Kelas', 'route' => 'wali-kelas.index', 'desc' => 'Penugasan guru sebagai wali'],
                    ['label' => 'Guru Pengampu', 'route' => 'guru-mapel.index', 'desc' => 'Assignment mapel dan rombel'],
                    ['label' => 'Jadwal Pelajaran', 'route' => 'roster.index', 'desc' => 'Roster berbasis database'],
                    ['label' => 'Input Nilai', 'route' => 'nilai.index', 'desc' => 'Nilai siswa dan rekap'],
                ] as $link)
                    <a href="{{ route($link['route']) }}" class="rounded-2xl border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-blue-50 dark:border-slate-800 dark:hover:border-blue-700 dark:hover:bg-blue-950/40">
                        <div class="font-bold text-slate-900 dark:text-white">{{ $link['label'] }}</div>
                        <div class="mt-1 text-sm text-slate-500">{{ $link['desc'] }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
