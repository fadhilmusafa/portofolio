<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Wali Kelas</h1>
            <p class="text-sm text-slate-500">Tetapkan guru dari database tenaga pendidik sebagai wali rombel.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <form method="GET" class="grid flex-1 grid-cols-1 gap-3 md:grid-cols-4">
                    <input name="tahun_ajaran" value="{{ request('tahun_ajaran') }}" placeholder="Tahun ajaran" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <select name="semester" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Semua semester</option>
                        <option value="Ganjil" @selected(request('semester') === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected(request('semester') === 'Genap')>Genap</option>
                    </select>
                    <select name="status" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-bold text-white dark:bg-white dark:text-slate-900">Filter</button>
                </form>
                @if(auth()->user()->role === 'operator')
                    <a href="{{ route('wali-kelas.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-center text-sm font-bold text-white shadow-sm">Tetapkan Wali</a>
                @endif
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="hidden md:block">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950">
                        <tr>
                            <th class="px-4 py-3">Rombel</th>
                            <th class="px-4 py-3">Wali Kelas</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            @if(auth()->user()->role === 'operator')<th class="px-4 py-3 text-right">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($data as $item)
                            <tr>
                                <td class="px-4 py-3 font-bold">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->guru->nama_lengkap ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->tahun_ajaran }} / {{ $item->semester }}</td>
                                <td class="px-4 py-3">{{ $item->tanggal_mulai ?: '-' }} - {{ $item->tanggal_selesai ?: '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-bold {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                @if(auth()->user()->role === 'operator')
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('wali-kelas.edit', $item->id) }}" class="font-semibold text-blue-600">Edit</a>
                                        <form method="POST" action="{{ route('wali-kelas.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus penugasan wali kelas ini?')">
                                            @csrf @method('DELETE')
                                            <button class="ml-3 font-semibold text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada wali kelas yang ditetapkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden dark:divide-slate-800">
                @forelse($data as $item)
                    <article class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="font-bold">{{ $item->kelas->nama_kelas ?? '-' }}</h2>
                                <p class="text-sm text-slate-500">{{ $item->guru->nama_lengkap ?? '-' }}</p>
                            </div>
                            <span class="rounded-full px-2 py-1 text-xs font-bold {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <div class="mt-3 text-sm text-slate-600 dark:text-slate-300">{{ $item->tahun_ajaran }} / {{ $item->semester }}</div>
                        @if(auth()->user()->role === 'operator')
                            <div class="mt-4 flex gap-3">
                                <a href="{{ route('wali-kelas.edit', $item->id) }}" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-bold text-white">Edit</a>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="p-8 text-center text-slate-500">Belum ada wali kelas yang ditetapkan.</div>
                @endforelse
            </div>
        </section>

        {{ $data->links() }}
    </div>
</x-app-layout>
