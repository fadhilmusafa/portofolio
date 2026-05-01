<x-guest-layout>
    <div class="mx-auto max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
        <div class="bg-slate-950 px-6 py-7 text-white">
            <div class="text-2xl font-black tracking-tight">SISKA</div>
            <p class="mt-1 text-sm text-slate-300">Sistem Informasi Sekolah Akademik</p>
        </div>

        <div class="p-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="text-sm font-bold text-slate-700">Username atau Email</label>
                    <input id="login" class="mt-1 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" placeholder="operator atau operator@siska.local">
                    <x-input-error :messages="$errors->get('login')" class="mt-2" />
                </div>

                <div>
                    <label for="password" class="text-sm font-bold text-slate-700">Password</label>
                    <input id="password" class="mt-1 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-blue-600 hover:text-blue-700" href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                </div>

                <button class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-black text-white shadow-sm transition hover:bg-blue-700">
                    Masuk
                </button>
            </form>

            @php
                $waliDemo = null;
                $bendaharaDemo = null;
                if (\Illuminate\Support\Facades\Schema::hasTable('pengguna')) {
                    $bendaharaDemo = \App\Models\User::where('role', 'bendahara')->first();
                    if (\Illuminate\Support\Facades\Schema::hasTable('wali_kelas')) {
                        $waliDemo = \App\Models\User::where('role', 'guru')
                            ->whereIn('id_tenaga_pendidik', \App\Models\WaliKelas::where('status_aktif', true)->pluck('id_tenaga_pendidik'))
                            ->first();
                    }
                }
            @endphp
            <div class="mt-5 rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                <div class="font-bold text-slate-800">Akun uji cepat</div>
                <div class="mt-1">Operator: <span class="font-mono">mt2</span> / <span class="font-mono">SISKA-2026</span></div>
                <div>Guru: <span class="font-mono">mal2</span> / <span class="font-mono">SISKA-2026</span></div>
                @if($waliDemo)
                    <div>Wali Kelas: <span class="font-mono">{{ $waliDemo->nama_pengguna }}</span> / <span class="font-mono">SISKA-2026</span></div>
                @endif
                @if($bendaharaDemo)
                    <div>Bendahara: <span class="font-mono">{{ $bendaharaDemo->nama_pengguna }}</span> / <span class="font-mono">SISKA-2026</span></div>
                @endif
            </div>
        </div>
    </div>
</x-guest-layout>
