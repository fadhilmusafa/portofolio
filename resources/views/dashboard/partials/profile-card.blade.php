<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Profil Login</p>
            <h2 class="mt-1 text-lg font-black text-slate-900 dark:text-white">{{ auth()->user()->nama_lengkap ?? auth()->user()->nama_pengguna }}</h2>
            <p class="text-sm text-slate-500">{{ auth()->user()->email ?: 'Email belum diisi' }} · {{ strtoupper(auth()->user()->role) }}</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-center text-sm font-bold text-white">Buka Profil</a>
    </div>
</section>
