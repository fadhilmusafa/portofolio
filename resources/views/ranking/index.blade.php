<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold">Ranking Kelas</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Peringkat dihitung dari nilai berstatus submitted atau locked.</p>
        </div>
    </x-slot>

    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <form method="GET" class="grid gap-3 md:grid-cols-4">
                <select name="id_kelas" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected((int) $kelasId === $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <input name="tahun_ajaran" value="{{ $tahunAjaran }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <select name="semester" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <option value="Ganjil" @selected($semester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($semester === 'Genap')>Genap</option>
                </select>
                <button class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800 dark:bg-white dark:text-slate-950">Tampilkan</button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-2 border-b border-slate-200 p-4 sm:flex-row sm:items-end sm:justify-between dark:border-slate-800">
                <div>
                    <h2 class="font-black text-slate-900 dark:text-white">{{ $kelasAktif->nama_kelas ?? 'Pilih Kelas' }}</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $tahunAjaran }} / {{ $semester }}</p>
                </div>
                <div class="rounded-xl bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-200">{{ $rankings->whereNotNull('ranking')->count() }} siswa memiliki nilai</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                        <tr>
                            <th class="p-3">Rank</th>
                            <th class="p-3">Siswa</th>
                            <th class="p-3">NIS</th>
                            <th class="p-3 text-right">Rata-rata</th>
                            <th class="p-3 text-right">Jumlah Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($rankings as $row)
                            <tr>
                                <td class="p-3">
                                    @if($row['ranking'])
                                        <span class="grid h-9 w-9 place-items-center rounded-xl font-black {{ $row['ranking'] <= 3 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">{{ $row['ranking'] }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 font-bold text-slate-900 dark:text-white">{{ $row['siswa']->nama_lengkap ?? '-' }}</td>
                                <td class="p-3 text-slate-500">{{ $row['siswa']->nis ?? '-' }}</td>
                                <td class="p-3 text-right font-black">{{ $row['rata_nilai'] ?? '-' }}</td>
                                <td class="p-3 text-right">{{ $row['jumlah_nilai'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada data ranking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
