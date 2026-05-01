<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Tenaga Pendidik
            </h2>

            <a href="{{ route('tenaga-pendidik.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Tambah Data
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

                <form method="GET" action="{{ route('tenaga-pendidik.index') }}" class="mb-4 flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, kode guru, jabatan, atau bidang studi..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <button type="submit"
                            class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('tenaga-pendidik.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 border text-left">No</th>
                                <th class="px-3 py-2 border text-left">Nama Lengkap</th>
                                <th class="px-3 py-2 border text-left">Kode Guru</th>
                                <th class="px-3 py-2 border text-left">JK</th>
                                <th class="px-3 py-2 border text-left">Jabatan</th>
                                <th class="px-3 py-2 border text-left">Status</th>
                                <th class="px-3 py-2 border text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($data as $index => $guru)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 border">
                                        {{ $data->firstItem() + $index }}
                                    </td>

                                    <td class="px-3 py-2 border font-medium">
                                        {{ $guru->nama_lengkap }}
                                    </td>

                                    <td class="px-3 py-2 border">
                                        {{ $guru->kode_guru ?: '-' }}
                                    </td>

                                    <td class="px-3 py-2 border">
                                        {{ $guru->jenis_kelamin ?: '-' }}
                                    </td>

                                    <td class="px-3 py-2 border">
                                        {{ $guru->jabatan_tugas ?: '-' }}
                                    </td>

                                    <td class="px-3 py-2 border">
                                        @if($guru->status_aktif)
                                            <span class="text-green-600 font-semibold">Aktif</span>
                                        @else
                                            <span class="text-red-600 font-semibold">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-2 border text-center whitespace-nowrap">
                                        <a href="{{ route('tenaga-pendidik.show', $guru->id) }}"
                                           class="text-gray-700 hover:underline">
                                            Detail
                                        </a>

                                        <span class="text-gray-400 mx-1">|</span>

                                        <a href="{{ route('tenaga-pendidik.edit', $guru->id) }}"
                                           class="text-blue-600 hover:underline">
                                            Edit
                                        </a>

                                        <span class="text-gray-400 mx-1">|</span>

                                        <form action="{{ route('tenaga-pendidik.destroy', $guru->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-6 border text-center text-gray-500">
                                        Data tenaga pendidik belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $data->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>