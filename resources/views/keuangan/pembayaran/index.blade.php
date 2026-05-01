<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Pembayaran</h1><p class="text-sm text-slate-500 dark:text-slate-400">Riwayat pembayaran dan bukti pembayaran siswa.</p></div></x-slot>
    @include('shared.flash')
    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" class="flex gap-2">
                    <input type="month" name="bulan" value="{{ request('bulan') }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <button class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white dark:bg-white dark:text-slate-950">Filter</button>
                </form>
                <a href="{{ route('pembayaran.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-center text-sm font-bold text-white">Input Pembayaran</a>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400"><tr><th class="p-3 text-left">Kwitansi</th><th class="p-3">Siswa</th><th class="p-3">Tagihan</th><th class="p-3">Periode</th><th class="p-3">Tanggal</th><th class="p-3 text-right">Nominal</th><th class="p-3"></th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($data as $item)
                            <tr>
                                <td class="p-3 font-bold">{{ $item->nomor_kwitansi }}</td>
                                <td class="p-3">{{ $item->tagihan->siswa->nama_lengkap ?? '-' }}</td>
                                <td class="p-3">{{ $item->tagihan->jenisTagihan->nama_tagihan ?? '-' }}</td>
                                <td class="p-3">{{ optional($item->tagihan->periode_bulan)->translatedFormat('F Y') ?: '-' }}</td>
                                <td class="p-3">{{ $item->tanggal_bayar }}</td>
                                <td class="p-3 text-right">Rp {{ number_format($item->nominal_bayar,0,',','.') }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('pembayaran.receipt', $item->id) }}" class="font-semibold text-emerald-600 dark:text-emerald-300">Bukti</a>
                                    <a href="{{ route('pembayaran.edit', $item->id) }}" class="ml-3 font-semibold text-blue-600 dark:text-blue-300">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $data->links() }}</div>
        </section>
    </div>
</x-app-layout>
