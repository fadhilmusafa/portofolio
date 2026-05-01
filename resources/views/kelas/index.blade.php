<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Data Kelas
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola rombel, tingkat, jurusan, dan kode kelas.
                </p>
            </div>

            <a href="{{ route('kelas.create') }}"
               class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm">
                + Tambah Kelas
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

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('kelas.index') }}" class="mb-4 flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kelas, tingkat, jurusan..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <button class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('kelas.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-3 py-3 border-b text-left">No</th>
                                <th class="px-3 py-3 border-b text-left">Nama Kelas</th>
                                <th class="px-3 py-3 border-b text-left">Tingkat</th>
                                <th class="px-3 py-3 border-b text-left">Jurusan</th>
                                <th class="px-3 py-3 border-b text-left">Kode</th>
                                <th class="px-3 py-3 border-b text-left">Status</th>
                                <th class="px-3 py-3 border-b text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($data as $index => $kelas)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-3">
                                        {{ $data->firstItem() + $index }}
                                    </td>

                                    <td class="px-3 py-3 font-semibold text-gray-900">
                                        {{ $kelas->nama_kelas }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $kelas->tingkat ?: '-' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $kelas->jurusan ?: '-' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $kelas->kode_kelas ?: '-' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        @if($kelas->status_aktif)
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-semibold">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        <a href="{{ route('kelas.show', $kelas->id) }}" class="text-gray-700 hover:underline">
                                            Detail
                                        </a>
                                        <span class="text-gray-400 mx-1">|</span>
                                        <a href="{{ route('kelas.edit', $kelas->id) }}" class="text-blue-600 hover:underline">
                                            Edit
                                        </a>
                                        <span class="text-gray-400 mx-1">|</span>
                                        <form action="{{ route('kelas.destroy', $kelas->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                                    <td colspan="7" class="px-3 py-8 text-center text-gray-500">
                                        Data kelas belum tersedia.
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