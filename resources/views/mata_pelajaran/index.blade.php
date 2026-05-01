<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">
                    Mata Pelajaran
                </h2>
                <p class="text-sm text-gray-500">
                    Kelola daftar mata pelajaran SISKA.
                </p>
            </div>

            <a href="{{ route('mata-pelajaran.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Tambah Mapel
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form method="GET" action="{{ route('mata-pelajaran.index') }}" class="mb-4 flex gap-2">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari kode / nama mapel..."
                           class="w-full border-gray-300 rounded-md shadow-sm">

                    <button class="bg-gray-800 text-white px-4 py-2 rounded">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('mata-pelajaran.index') }}"
                           class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-3 py-3 text-left border-b">No</th>
                                <th class="px-3 py-3 text-left border-b">Kode</th>
                                <th class="px-3 py-3 text-left border-b">Nama Mapel</th>
                                <th class="px-3 py-3 text-left border-b">Kelompok</th>
                                <th class="px-3 py-3 text-left border-b">Status</th>
                                <th class="px-3 py-3 text-center border-b">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($data as $index => $mapel)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-3 py-3 border-b">
                                        {{ $data->firstItem() + $index }}
                                    </td>

                                    <td class="px-3 py-3 border-b">
                                        {{ $mapel->kode_mapel ?: '-' }}
                                    </td>

                                    <td class="px-3 py-3 border-b font-semibold">
                                        {{ $mapel->nama_mapel }}
                                    </td>

                                    <td class="px-3 py-3 border-b">
                                        {{ $mapel->kelompok ?: '-' }}
                                    </td>

                                    <td class="px-3 py-3 border-b">
                                        @if($mapel->status_aktif)
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 border-b text-center">
                                        <a href="{{ route('mata-pelajaran.show', $mapel->id) }}"
                                           class="text-gray-700 dark:text-gray-200 hover:underline">
                                            Detail
                                        </a>

                                        <span class="text-gray-400 mx-1">|</span>

                                        <a href="{{ route('mata-pelajaran.edit', $mapel->id) }}"
                                           class="text-blue-600 hover:underline">
                                            Edit
                                        </a>

                                        <span class="text-gray-400 mx-1">|</span>

                                        <form action="{{ route('mata-pelajaran.destroy', $mapel->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus mapel ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-8 text-center text-gray-500">
                                        Data mata pelajaran belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $data->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>