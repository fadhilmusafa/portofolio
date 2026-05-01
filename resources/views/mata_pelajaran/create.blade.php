<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">
            Tambah Mata Pelajaran
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('mata-pelajaran.store') }}">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium">Kode Mapel</label>
                            <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Nama Mapel</label>
                            <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}"
                                   required
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Kelompok</label>
                            <input type="text" name="kelompok" value="{{ old('kelompok') }}"
                                   placeholder="Umum / Produktif / Muatan Lokal"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <label class="inline-flex items-center">
                            <input type="checkbox" name="status_aktif" value="1" checked
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span class="ml-2 text-sm">Aktif</span>
                        </label>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('mata-pelajaran.index') }}"
                           class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>