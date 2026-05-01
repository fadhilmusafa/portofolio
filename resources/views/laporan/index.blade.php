<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Laporan Utama</h1><p class="text-sm text-slate-500">Ringkasan akademik, absensi, nilai, dan keuangan.</p></div></x-slot>
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        @foreach([
            ['label' => 'Siswa', 'value' => $totalSiswa],
            ['label' => 'Guru', 'value' => $totalGuru],
            ['label' => 'Rombel', 'value' => $totalKelas],
            ['label' => 'Absensi Hari Ini', 'value' => $absensiHariIni],
            ['label' => 'Rata-rata Nilai', 'value' => $rataNilai ? number_format($rataNilai, 2) : '-'],
            ['label' => 'Total Tagihan', 'value' => 'Rp '.number_format($totalTagihan, 0, ',', '.')],
            ['label' => 'Pembayaran', 'value' => 'Rp '.number_format($totalPembayaran, 0, ',', '.')],
            ['label' => 'Tunggakan', 'value' => 'Rp '.number_format($tunggakan, 0, ',', '.')],
        ] as $card)
            <div class="rounded-2xl border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold uppercase text-slate-400">{{ $card['label'] }}</p><p class="mt-2 text-2xl font-black">{{ $card['value'] }}</p></div>
        @endforeach
    </div>
</x-app-layout>
