<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Mapping Siswa Kelas</h2>
            <a href="{{ route('siswa-kelas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Mapping</a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>@endif
        <div class="bg-white p-6 rounded shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-5">
                <select name="id_kelas" class="border-gray-300 rounded">
                    <option value="">Semua kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected(request('id_kelas') == $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <input name="tahun_ajaran" value="{{ request('tahun_ajaran') }}" placeholder="2025/2026" class="border-gray-300 rounded">
                <select name="semester" class="border-gray-300 rounded">
                    <option value="">Semua semester</option>
                    <option value="Ganjil" @selected(request('semester') === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected(request('semester') === 'Genap')>Genap</option>
                </select>
                <button class="bg-gray-800 text-white rounded px-4 py-2">Filter</button>
                <a href="{{ route('siswa-kelas.index') }}" class="bg-gray-200 rounded px-4 py-2 text-center">Reset</a>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100"><tr><th class="p-3 text-left">Siswa</th><th class="p-3 text-left">Kelas</th><th class="p-3 text-left">Periode</th><th class="p-3 text-left">Status</th><th class="p-3 text-center">Aksi</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($data as $item)
                            <tr>
                                <td class="p-3">{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                                <td class="p-3">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                <td class="p-3">{{ $item->tahun_ajaran }} / {{ $item->semester }}</td>
                                <td class="p-3">{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="p-3 text-center">
                                    <a href="{{ route('siswa-kelas.edit', $item->id) }}" class="text-blue-600">Edit</a>
                                    <form method="POST" action="{{ route('siswa-kelas.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus mapping ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-gray-500">Mapping belum tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $data->links() }}</div>
        </div>
    </div>
</x-app-layout>
