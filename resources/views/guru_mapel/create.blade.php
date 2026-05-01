<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">
            Assign Guru Mata Pelajaran
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('guru-mapel.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Guru</label>
                            <select name="id_tenaga_pendidik" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Pilih Guru</option>
                                @foreach($guru as $g)
                                    <option value="{{ $g->id }}" @selected(old('id_tenaga_pendidik') == $g->id)>
                                        {{ $g->nama_lengkap }} {{ $g->kode_guru ? '('.$g->kode_guru.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Mata Pelajaran</label>
                            <select name="id_mata_pelajaran" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Pilih Mapel</option>
                                @foreach($mapel as $m)
                                    <option value="{{ $m->id }}" @selected(old('id_mata_pelajaran') == $m->id)>
                                        {{ $m->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Kelas</label>
                            <select name="id_kelas" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" @selected(old('id_kelas') == $k->id)>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Pilih kelas tertentu agar guru hanya input nilai kelas tersebut.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2025/2026') }}"
                                   required
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Semester</label>
                            <select name="semester" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Ganjil" @selected(old('semester', 'Ganjil') === 'Ganjil')>Ganjil</option>
                                <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="status_aktif" value="1" checked
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm">Aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('guru-mapel.index') }}"
                           class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>