<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    @php
        $role = auth()->user()->role;
    @endphp

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">

                    <!-- Dashboard -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <!-- Roster (SEMUA ROLE) -->
                    <x-nav-link :href="route('roster.index')">
                        Roster
                    </x-nav-link>

                    {{-- ================= OPERATOR ================= --}}
                    @if($role == 'operator')

                        <x-nav-link :href="route('siswa.index')">
                            Siswa
                        </x-nav-link>

                        <x-nav-link :href="route('kelas.index')">
                            Kelas
                        </x-nav-link>

                        <x-nav-link :href="route('tenaga-pendidik.index')">
                            Guru
                        </x-nav-link>

                    @endif

                    {{-- ================= GURU ================= --}}
                    @if($role == 'operator' || $role == 'guru')

                        <x-nav-link :href="route('absensi.pilih')">
                            Absensi
                        </x-nav-link>

                    @endif

                    {{-- ================= KEPSEK ================= --}}
                    @if($role == 'operator' || $role == 'kepsek')

                        <x-nav-link :href="route('absensi.rekap')">
                            Rekap
                        </x-nav-link>

                        <x-nav-link :href="route('absensi.dashboard')">
                            Statistik
                        </x-nav-link>

                    @endif

                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="text-sm text-gray-500 mr-3">
                    {{ strtoupper($role) }}
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm text-gray-500 bg-white rounded-md">
                            <div>{{ Auth::user()->nama_pengguna }}</div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('roster.index')">
                Roster
            </x-responsive-nav-link>

            @if($role == 'operator')
                <x-responsive-nav-link :href="route('siswa.index')">Siswa</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('kelas.index')">Kelas</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tenaga-pendidik.index')">Guru</x-responsive-nav-link>
            @endif

            @if($role == 'operator' || $role == 'guru')
                <x-responsive-nav-link :href="route('absensi.pilih')">Absensi</x-responsive-nav-link>
            @endif

            @if($role == 'operator' || $role == 'kepsek')
                <x-responsive-nav-link :href="route('absensi.rekap')">Rekap</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('absensi.dashboard')">Statistik</x-responsive-nav-link>
            @endif

        </div>
    </div>
</nav>