<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Tagihan</h1><p class="text-sm text-slate-500 dark:text-slate-400">Kelola tagihan siswa, termasuk periode SPP.</p></div></x-slot>
    @include('shared.flash')
    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" class="grid flex-1 gap-3 md:grid-cols-4">
                    <select name="id_siswa" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Semua siswa</option>
                        @foreach($siswa as $row)<option value="{{ $row->id }}" @selected((int) request('id_siswa') === $row->id)>{{ $row->nama_lengkap }}</option>@endforeach
                    </select>
                    <input type="month" name="bulan" value="{{ request('bulan') }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <select name="status" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Semua status</option>
                        @foreach(['belum_bayar' => 'Belum bayar', 'cicilan' => 'Cicilan', 'lunas' => 'Lunas'] as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white dark:bg-white dark:text-slate-950">Filter</button>
                </form>
                <a href="{{ route('tagihan.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-center text-sm font-bold text-white">Buat Tagihan</a>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400"><tr><th class="p-3 text-left">Siswa</th><th class="p-3">Jenis</th><th class="p-3">Periode</th><th class="p-3 text-right">Nominal</th><th class="p-3 text-right">Bayar</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($data as $item)
                        <tr>
                            <td class="p-3 font-bold">{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                            <td class="p-3">{{ $item->jenisTagihan->nama_tagihan ?? '-' }}</td>
                            <td class="p-3">{{ optional($item->periode_bulan)->translatedFormat('F Y') ?: '-' }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($item->nominal,0,',','.') }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($item->total_bayar,0,',','.') }}</td>
                            <td class="p-3"><span class="rounded-full px-2 py-1 text-xs font-bold {{ $item->status === 'lunas' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-200' : ($item->status === 'cicilan' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-200' : 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-200') }}">{{ str_replace('_',' ',$item->status) }}</span></td>
                            <td class="p-3 text-right"><a href="{{ route('tagihan.edit', $item->id) }}" class="font-semibold text-blue-600 dark:text-blue-300">Edit</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $data->links() }}</div>
        </section>
    </div>
</x-app-layout>
