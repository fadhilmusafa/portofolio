<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">Roster Pelajaran</h2>
                <p class="text-sm text-gray-500">Jadwal pelajaran berbasis database.</p>
            </div>
            @if(auth()->user()->role === 'operator')
                <div class="flex gap-2">
                    <a href="{{ route('roster.live') }}" class="bg-slate-900 text-white px-4 py-2 rounded">Roster Realtime</a>
                    <a href="{{ route('roster.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Jadwal</a>
                </div>
            @else
                <a href="{{ route('roster.live') }}" class="bg-slate-900 text-white px-4 py-2 rounded">Roster Realtime</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-5">
                <select name="hari" class="border-gray-300 rounded">
                    <option value="">Semua hari</option>
                    @foreach($hariList as $hari)
                        <option value="{{ $hari }}" @selected(request('hari') === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>
                <select name="id_kelas" class="border-gray-300 rounded">
                    <option value="">Semua kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected(request('id_kelas') == $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <button class="bg-gray-800 text-white px-4 py-2 rounded">Filter</button>
                <a href="{{ route('roster.index') }}" class="bg-gray-200 px-4 py-2 rounded text-center">Reset</a>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Hari</th>
                            <th class="px-3 py-2 text-left">Jam</th>
                            <th class="px-3 py-2 text-left">Kelas</th>
                            <th class="px-3 py-2 text-left">Mata Pelajaran</th>
                            <th class="px-3 py-2 text-left">Guru</th>
                            <th class="px-3 py-2 text-left">Periode</th>
                            @if(auth()->user()->role === 'operator')<th class="px-3 py-2 text-center">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($data as $jadwal)
                            <tr>
                                <td class="px-3 py-2 font-semibold">{{ $jadwal->hari }}</td>
                                <td class="px-3 py-2">Ke-{{ $jadwal->jam_ke }}<br><span class="text-xs text-gray-500">{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</span></td>
                                <td class="px-3 py-2">{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $jadwal->guru->nama_lengkap ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $jadwal->tahun_ajaran }} / {{ $jadwal->semester }}</td>
                                @if(auth()->user()->role === 'operator')
                                    <td class="px-3 py-2 text-center whitespace-nowrap">
                                        <a href="{{ route('roster.edit', $jadwal->id) }}" class="text-blue-600">Edit</a>
                                        <form method="POST" action="{{ route('roster.destroy', $jadwal->id) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 ml-2">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">Jadwal belum tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $data->links() }}</div>
        </div>
    </div>
</x-app-layout>
