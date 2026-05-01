<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">
                Detail Guru Mata Pelajaran
            </h2>

            <a href="{{ route('guru-mapel.index') }}"
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Guru</p>
                        <p class="font-semibold">{{ $guruMapel->guru->nama_lengkap ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kode Guru</p>
                        <p class="font-semibold">{{ $guruMapel->guru->kode_guru ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Mata Pelajaran</p>
                        <p class="font-semibold">{{ $guruMapel->mataPelajaran->nama_mapel ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kelas</p>
                        <p class="font-semibold">{{ $guruMapel->kelas->nama_kelas ?? 'Semua Kelas' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tahun Ajaran</p>
                        <p class="font-semibold">{{ $guruMapel->tahun_ajaran }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Semester</p>
                        <p class="font-semibold">{{ $guruMapel->semester }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">
                            @if($guruMapel->status_aktif)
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