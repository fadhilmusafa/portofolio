<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @include('dashboard.partials.profile-card')
        <div class="mt-4"></div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded shadow"><p class="text-sm text-gray-500">Total Siswa</p><p class="text-3xl font-bold">{{ $data['total_siswa'] }}</p></div>
            <div class="bg-white p-5 rounded shadow"><p class="text-sm text-gray-500">Total Kelas</p><p class="text-3xl font-bold">{{ $data['total_kelas'] }}</p></div>
            <div class="bg-white p-5 rounded shadow"><p class="text-sm text-gray-500">Total Guru</p><p class="text-3xl font-bold">{{ $data['total_guru'] }}</p></div>
            <div class="bg-white p-5 rounded shadow"><p class="text-sm text-gray-500">Total Nilai</p><p class="text-3xl font-bold">{{ $data['total_nilai'] }}</p></div>
        </div>
    </div>
</x-app-layout>
