<x-app-layout>
    @php
    $role = auth()->user()->role;
    @endphp
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Data Siswa
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola data identitas siswa, NIS/NIPD, NISN, orang tua, dan status aktif.
                </p>
            </div>

            <a href="{{ route('siswa.create') }}"
               class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm">
                @if($role === 'operator')
    <a href="{{ route('siswa.create') }}"
       class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm">
        + Tambah Siswa
    </a>
@else
    <button type="button"
            onclick="alert('Hanya Operator yang bisa menambah data siswa. Silakan hubungi Operator atau gunakan akun Operator.')"
            class="inline-flex items-center justify-center bg-gray-400 text-white px-4 py-2 rounded-md shadow-sm cursor-not-allowed">
        + Tambah Siswa
    </button>
@endif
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

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $data->total() }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Ditampilkan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $data->count() }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Halaman</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $data->currentPage() }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Status Sistem</p>
                    <p class="text-2xl font-bold text-green-600">Aktif</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="GET" action="{{ route('siswa.index') }}" class="mb-5">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <div class="md:col-span-8">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama, NIS/NIPD, NISN, tempat lahir, nama ayah, atau nama ibu..."
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <div class="md:col-span-2">
                            <select
                                name="jenis_kelamin"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Semua JK</option>
                                <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 flex gap-2">
                            <button type="submit"
                                    class="w-full bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md">
                                Cari
                            </button>

                            @if(request('search') || request('jenis_kelamin'))
                                <a href="{{ route('siswa.index') }}"
                                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                <div class="mb-4 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div class="text-sm text-gray-600">
                        Menampilkan
                        <span class="font-semibold">{{ $data->firstItem() ?? 0 }}</span>
                        sampai
                        <span class="font-semibold">{{ $data->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-semibold">{{ $data->total() }}</span>
                        data siswa.
                    </div>

                    <div class="text-sm text-gray-500">
                        Gunakan pencarian untuk menemukan siswa lebih cepat.
                    </div>
                </div>

                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-3 py-3 border-b text-left">No</th>
                                <th class="px-3 py-3 border-b text-left">Identitas Siswa</th>
                                <th class="px-3 py-3 border-b text-left">NIS / NISN</th>
                                <th class="px-3 py-3 border-b text-left">JK</th>
                                <th class="px-3 py-3 border-b text-left">TTL</th>
                                <th class="px-3 py-3 border-b text-left">Orang Tua</th>
                                <th class="px-3 py-3 border-b text-left">Kontak</th>
                                <th class="px-3 py-3 border-b text-left">Status</th>
                                <th class="px-3 py-3 border-b text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($data as $index => $siswa)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-3 align-top text-gray-600">
                                        {{ $data->firstItem() + $index }}
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        <div class="font-semibold text-gray-900">
                                            {{ $siswa->nama_lengkap ?: '-' }}
                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $siswa->alamat ?: 'Alamat belum tersedia' }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        <div>
                                            <span class="text-xs text-gray-500">NIS/NIPD:</span>
                                            <span class="font-medium">{{ $siswa->nis ?: '-' }}</span>
                                        </div>

                                        <div class="mt-1">
                                            <span class="text-xs text-gray-500">NISN:</span>
                                            <span class="font-medium">{{ $siswa->nisn ?: '-' }}</span>
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        @if($siswa->jenis_kelamin === 'L')
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                                L
                                            </span>
                                        @elseif($siswa->jenis_kelamin === 'P')
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-700">
                                                P
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        <div>{{ $siswa->tempat_lahir ?: '-' }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') : '-' }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        <div>
                                            <span class="text-xs text-gray-500">Ayah:</span>
                                            {{ $siswa->nama_ayah ?: '-' }}
                                        </div>

                                        <div class="mt-1">
                                            <span class="text-xs text-gray-500">Ibu:</span>
                                            {{ $siswa->nama_ibu ?: '-' }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        <div>{{ $siswa->no_hp_orang_tua ?: '-' }}</div>
                                    </td>

                                    <td class="px-3 py-3 align-top">
                                        @if($siswa->status_aktif)
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-semibold">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3 align-top text-center whitespace-nowrap">
                                        <a href="{{ route('siswa.show', $siswa->id) }}"
                                           class="text-gray-700 hover:underline">
                                            Detail
                                        </a>

                                        <span class="text-gray-400 mx-1">|</span>

@if($role === 'operator')
    <a href="{{ route('siswa.edit', $siswa->id) }}"
       class="text-blue-600 hover:underline">
        Edit
    </a>
@else
    <button type="button"
            onclick="alert('Hanya Operator yang bisa mengedit data siswa. Silakan hubungi Operator atau gunakan akun Operator.')"
            class="text-gray-400 cursor-not-allowed">
        Edit
    </button>
@endif

                                        <span class="text-gray-400 mx-1">|</span>

                                        <form action="{{ route('siswa.destroy', $siswa->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                            @csrf
                                            @method('DELETE')

@if($role === 'operator')
    <form action="{{ route('siswa.destroy', $siswa->id) }}"
          method="POST"
          class="inline"
          onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="text-red-600 hover:underline">
            Hapus
        </button>
    </form>
@else
    <button type="button"
            onclick="alert('Hanya Operator yang bisa menghapus data siswa. Silakan hubungi Operator atau gunakan akun Operator.')"
            class="text-gray-400 cursor-not-allowed">
        Hapus
    </button>
@endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-8 text-center text-gray-500">
                                        Data siswa belum tersedia.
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