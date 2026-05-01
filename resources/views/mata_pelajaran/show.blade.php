<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">
                Detail Mata Pelajaran
            </h2>

            <a href="{{ route('mata-pelajaran.index') }}"
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Kode Mapel</p>
                        <p class="font-semibold">{{ $mataPelajaran->kode_mapel ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nama Mapel</p>
                        <p class="font-semibold">{{ $mataPelajaran->nama_mapel }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Kelompok</p>
                        <p class="font-semibold">{{ $mataPelajaran->kelompok ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        @if($mataPelajaran->status_aktif)
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                Aktif
                            </span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>