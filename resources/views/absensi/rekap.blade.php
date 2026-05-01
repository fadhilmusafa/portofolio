<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Rekap Absensi
                </h2>
                <p class="text-sm text-gray-500">
                    Lihat rekap absensi siswa berdasarkan tanggal dan kelas.
                </p>
            </div>

            <a href="{{ route('absensi.pilih') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Input Absensi
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6 mb-5">
                <form method="GET" action="{{ route('absensi.rekap') }}"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3">

                    <div class="md:col-span-4">
                        <label class="block text-sm text-gray-600 mb-1">Tanggal</label>
                        <input type="date"
                               name="tanggal"
                               value="{{ $tanggal }}"
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="md:col-span-5">
                        <label class="block text-sm text-gray-600 mb-1">Kelas</label>
                        <select name="id_kelas"
                                class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}"
                                    @selected((string) $id_kelas === (string) $kelas->id)>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 flex items-end gap-2">
                        <button class="w-full bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                            Tampilkan
                        </button>

                        <a href="{{ route('absensi.rekap') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                            Reset
                        </a>
                    </div>
					<a href="{{ route('absensi.export', ['tanggal' => $tanggal, 'id_kelas' => $id_kelas]) }}"
   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
    Export Excel
</a>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Hadir</p>
                    <p class="text-2xl font-bold text-green-600">{{ $summary['hadir'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Izin</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $summary['izin'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Sakit</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $summary['sakit'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-sm text-gray-500">Alpha</p>
                    <p class="text-2xl font-bold text-red-600">{{ $summary['alpha'] }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-3 text-left border-b">No</th>
                                <th class="px-3 py-3 text-left border-b">Nama Siswa</th>
                                <th class="px-3 py-3 text-left border-b">Kelas</th>
                                <th class="px-3 py-3 text-left border-b">Tanggal</th>
                                <th class="px-3 py-3 text-left border-b">Status</th>
                                <th class="px-3 py-3 text-left border-b">Keterangan</th>
								<th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
    @forelse($data as $index => $absen)
        <tr class="hover:bg-gray-50">
            <td class="px-3 py-3 border-b">
                {{ $index + 1 }}
            </td>

            <td class="px-3 py-3 border-b font-medium">
                {{ $absen->siswaKelas->siswa->nama_lengkap ?? '-' }}
            </td>

            <td class="px-3 py-3 border-b">
                {{ $absen->siswaKelas->kelas->nama_kelas ?? '-' }}
            </td>

            <td class="px-3 py-3 border-b">
                {{ \Carbon\Carbon::parse($absen->tanggal)->format('d-m-Y') }}
            </td>

            <td class="px-3 py-3 border-b">
                @if($absen->status === 'hadir')
                    <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Hadir</span>
                @elseif($absen->status === 'izin')
                    <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Izin</span>
                @elseif($absen->status === 'sakit')
                    <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">Sakit</span>
                @else
                    <span class="px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">Alpha</span>
                @endif
            </td>

            <td class="px-3 py-3 border-b">
                {{ $absen->keterangan ?: '-' }}
            </td>


            <td class="px-3 py-3 border-b">
                <a href="{{ route('absensi.rekap.siswa', $absen->siswaKelas->id_siswa) }}"
                   class="text-blue-600 hover:underline">
                    Detail
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-3 py-8 text-center text-gray-500">
                Belum ada data absensi untuk filter ini.
            </td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>