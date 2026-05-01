<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Tenaga Kependidikan</h2>
            <a href="{{ route('tenaga-kependidikan.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>
        </div>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>@endif
        <div class="bg-white p-6 rounded shadow-sm">
            <form method="GET" class="flex gap-2 mb-5">
                <input name="search" value="{{ request('search') }}" placeholder="Cari nama, jabatan, NIP/NUPTK..." class="flex-1 border-gray-300 rounded">
                <button class="bg-gray-800 text-white px-4 py-2 rounded">Cari</button>
            </form>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100"><tr><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Jabatan</th><th class="p-3 text-left">NIP/NUPTK</th><th class="p-3 text-left">Status</th><th class="p-3 text-center">Aksi</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($data as $pegawai)
                            <tr>
                                <td class="p-3 font-semibold">{{ $pegawai->nama_lengkap }}</td>
                                <td class="p-3">{{ $pegawai->jabatan_tugas ?: '-' }}</td>
                                <td class="p-3">{{ $pegawai->nip_nuptk ?: '-' }}</td>
                                <td class="p-3">{{ $pegawai->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="p-3 text-center">
                                    <a href="{{ route('tenaga-kependidikan.edit', $pegawai->id) }}" class="text-blue-600">Edit</a>
                                    <form method="POST" action="{{ route('tenaga-kependidikan.destroy', $pegawai->id) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="text-red-600 ml-2">Hapus</button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-gray-500">Data belum tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $data->links() }}</div>
        </div>
    </div>
</x-app-layout>
