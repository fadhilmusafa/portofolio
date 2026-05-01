<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Cek SPP</h1><p class="text-sm text-slate-500 dark:text-slate-400">Pantau bulan SPP yang sudah lunas dan download bukti pembayaran.</p></div></x-slot>
    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto]">
                <select name="id_siswa" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    @foreach($siswa as $row)<option value="{{ $row->id }}" @selected((int) $siswaId === $row->id)>{{ $row->nama_lengkap }} - {{ $row->nis }}</option>@endforeach
                </select>
                <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Cek SPP</button>
            </form>
        </section>

        @if($selected)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-xl font-black">{{ $selected->nama_lengkap }}</h2>
                        <p class="text-sm text-slate-500">NIS {{ $selected->nis ?? '-' }} · {{ $selected->kelasAktif->kelas->nama_kelas ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-200">
                        Lunas sampai: {{ $lunasSampai ? $lunasSampai->translatedFormat('F Y') : 'Belum ada' }}
                    </div>
                </div>
            </section>

            <section class="grid gap-3 md:grid-cols-3 lg:grid-cols-4">
                @foreach($tagihanSpp as $item)
                    @php $payment = $item->pembayaran->sortByDesc('tanggal_bayar')->first(); @endphp
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="text-xs font-bold uppercase text-slate-400">{{ optional($item->periode_bulan)->translatedFormat('F Y') ?: 'Tanpa Periode' }}</div>
                        <div class="mt-1 text-lg font-black">Rp {{ number_format($item->nominal,0,',','.') }}</div>
                        <div class="mt-2 rounded-full px-2 py-1 text-center text-xs font-bold {{ $item->status === 'lunas' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-200' : ($item->status === 'cicilan' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-200' : 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-200') }}">{{ str_replace('_',' ',$item->status) }}</div>
                        <div class="mt-3 text-sm text-slate-500">Dibayar: Rp {{ number_format($item->total_bayar,0,',','.') }}</div>
                        @if($payment)
                            <a href="{{ route('pembayaran.receipt', $payment->id) }}" class="mt-3 block rounded-xl border border-blue-200 px-3 py-2 text-center text-sm font-bold text-blue-700 hover:bg-blue-50 dark:border-blue-900 dark:text-blue-200 dark:hover:bg-blue-950">Download Bukti</a>
                        @endif
                    </article>
                @endforeach
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="mb-3 font-black">Tagihan Lain</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400"><tr><th class="p-3 text-left">Jenis</th><th class="p-3">Periode</th><th class="p-3 text-right">Nominal</th><th class="p-3 text-right">Bayar</th><th class="p-3">Status</th></tr></thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($tagihanLain as $item)
                                <tr><td class="p-3 font-bold">{{ $item->jenisTagihan->nama_tagihan ?? '-' }}</td><td class="p-3">{{ optional($item->periode_bulan)->translatedFormat('F Y') ?: '-' }}</td><td class="p-3 text-right">Rp {{ number_format($item->nominal,0,',','.') }}</td><td class="p-3 text-right">Rp {{ number_format($item->total_bayar,0,',','.') }}</td><td class="p-3">{{ str_replace('_',' ',$item->status) }}</td></tr>
                            @empty
                                <tr><td colspan="5" class="p-8 text-center text-slate-500">Tidak ada tagihan lain.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
