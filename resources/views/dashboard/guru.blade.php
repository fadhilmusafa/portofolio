<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Dashboard Guru</h1>
            <p class="text-sm text-slate-500">Jadwal, absensi, dan nilai sesuai penugasan.</p>
        </div>
    </x-slot>

    <div class="space-y-4">
        @include('dashboard.partials.profile-card')
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <a href="{{ route('roster.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-semibold text-slate-500">Jadwal Mengajar</div>
                <div class="mt-2 text-xl font-black">Lihat roster</div>
            </a>
            <a href="{{ route('nilai.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-semibold text-slate-500">Nilai</div>
                <div class="mt-2 text-xl font-black">Input dan rekap</div>
            </a>
            <a href="{{ route('wali.dashboard') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-semibold text-slate-500">Wali Kelas</div>
                <div class="mt-2 text-xl font-black">Dashboard kelas</div>
            </a>
            <a href="{{ route('absensi.pilih') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-semibold text-slate-500">Absensi</div>
                <div class="mt-2 text-xl font-black">Input harian</div>
            </a>
        </div>
    </div>
</x-app-layout>
