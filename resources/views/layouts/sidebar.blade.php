@php
    $role = auth()->user()->role ?? 'guest';
    $menuGroups = [
        'Utama' => [
            ['label' => 'Dashboard', 'icon' => 'D', 'route' => 'dashboard', 'roles' => ['operator', 'guru', 'kepsek', 'bendahara']],
            ['label' => 'Roster', 'icon' => 'J', 'route' => 'roster.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Roster Realtime', 'icon' => 'R', 'route' => 'roster.live', 'roles' => ['operator', 'guru', 'kepsek']],
        ],
        'Akademik' => [
            ['label' => 'Dashboard Wali', 'icon' => 'W', 'route' => 'wali.dashboard', 'roles' => ['operator', 'guru']],
            ['label' => 'Siswa', 'icon' => 'S', 'route' => 'siswa.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Siswa per Rombel', 'icon' => 'R', 'route' => 'siswa-kelas.index', 'roles' => ['operator']],
            ['label' => 'Rombel', 'icon' => 'K', 'route' => 'kelas.index', 'roles' => ['operator']],
            ['label' => 'Wali Kelas', 'icon' => 'W', 'route' => 'wali-kelas.index', 'roles' => ['operator', 'kepsek']],
            ['label' => 'Guru Pengampu', 'icon' => 'P', 'route' => 'guru-mapel.index', 'roles' => ['operator']],
            ['label' => 'Nilai', 'icon' => 'N', 'route' => 'nilai.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Ranking', 'icon' => '#', 'route' => 'ranking.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Denah Kelas', 'icon' => 'D', 'route' => 'denah.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Rapor', 'icon' => 'R', 'route' => 'rapor.index', 'roles' => ['operator', 'guru', 'kepsek']],
            ['label' => 'Absensi', 'icon' => 'A', 'route' => 'absensi.pilih', 'roles' => ['operator', 'guru']],
            ['label' => 'Rekap Absensi', 'icon' => 'R', 'route' => 'absensi.rekap', 'roles' => ['operator', 'guru', 'kepsek']],
        ],
        'Master' => [
            ['label' => 'Tahun Ajaran', 'icon' => 'T', 'route' => 'tahun-ajaran.index', 'roles' => ['operator']],
            ['label' => 'Semester', 'icon' => 'S', 'route' => 'semester.index', 'roles' => ['operator']],
            ['label' => 'Guru', 'icon' => 'G', 'route' => 'tenaga-pendidik.index', 'roles' => ['operator']],
            ['label' => 'Tendik', 'icon' => 'T', 'route' => 'tenaga-kependidikan.index', 'roles' => ['operator']],
            ['label' => 'Mata Pelajaran', 'icon' => 'M', 'route' => 'mata-pelajaran.index', 'roles' => ['operator']],
        ],
        'Keuangan' => [
            ['label' => 'Jenis Tagihan', 'icon' => 'J', 'route' => 'jenis-tagihan.index', 'roles' => ['operator', 'bendahara']],
            ['label' => 'Tagihan', 'icon' => 'T', 'route' => 'tagihan.index', 'roles' => ['operator', 'bendahara']],
            ['label' => 'Pembayaran', 'icon' => 'P', 'route' => 'pembayaran.index', 'roles' => ['operator', 'bendahara']],
            ['label' => 'Cek SPP', 'icon' => 'S', 'route' => 'spp.index', 'roles' => ['operator', 'bendahara']],
        ],
        'Monitoring' => [
            ['label' => 'Statistik', 'icon' => 'S', 'route' => 'absensi.dashboard', 'roles' => ['operator', 'kepsek']],
            ['label' => 'Laporan', 'icon' => 'L', 'route' => 'laporan.index', 'roles' => ['operator', 'kepsek']],
            ['label' => 'Audit Log', 'icon' => 'A', 'route' => 'audit.index', 'roles' => ['operator']],
        ],
    ];
@endphp

<aside
    x-cloak
    class="fixed inset-y-0 left-0 z-40 w-72 border-r border-slate-200 bg-white/95 shadow-xl backdrop-blur transition-transform duration-200 lg:static lg:translate-x-0 lg:shadow-none dark:border-slate-800 dark:bg-slate-950/95"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <a href="{{ route('dashboard') }}" class="min-w-0">
                <div class="text-xl font-black tracking-tight text-blue-700 dark:text-blue-300">SISKA</div>
                <div class="text-xs font-medium text-slate-500">Sistem Informasi Sekolah Akademik</div>
            </a>
            <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" @click="sidebarOpen = false">X</button>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
            @foreach($menuGroups as $group => $items)
                @php
                    $visibleItems = collect($items)->filter(fn ($item) => in_array($role, $item['roles']) && Route::has($item['route']));
                @endphp
                @if($visibleItems->isNotEmpty())
                    <div>
                        <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wide text-slate-400">{{ $group }}</div>
                        <div class="space-y-1">
                            @foreach($visibleItems as $item)
                                @php
                                    $pattern = str_replace('.index', '.*', $item['route']);
                                    $active = request()->routeIs($item['route']) || request()->routeIs($pattern);
                                @endphp
                                <a href="{{ route($item['route']) }}"
                                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-900' }}">
                                    <span class="grid h-8 w-8 place-items-center rounded-lg text-xs font-black {{ $active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600 dark:bg-slate-900 dark:text-slate-300' }}">{{ $item['icon'] }}</span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="border-t border-slate-200 p-4 dark:border-slate-800">
            <div class="rounded-xl bg-slate-100 p-3 dark:bg-slate-900">
                <div class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ auth()->user()->nama_pengguna ?? 'User' }}</div>
                <div class="text-xs font-semibold uppercase text-slate-500">{{ $role }}</div>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-900">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-950">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</aside>
