<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Kelas
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('kelas.edit', $kelas->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Edit
                </a>

                <a href="{{ route('kelas.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Nama Kelas</p>
                        <p class="font-semibold">{{ $kelas->nama_kelas }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kode Kelas</p>
                        <p class="font-semibold">{{ $kelas->kode_kelas ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tingkat</p>
                        <p class="font-semibold">{{ $kelas->tingkat ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jurusan</p>
                        <p class="font-semibold">{{ $kelas->jurusan ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">
                            @if($kelas->status_aktif)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-600">Nonaktif</span>
                            @endif
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>