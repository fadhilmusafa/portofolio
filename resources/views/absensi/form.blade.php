<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Input Absensi</h2>
                <p class="text-sm text-gray-500">
                    Kelas: <strong>{{ $kelas->nama_kelas }}</strong>
                </p>
            </div>

            <a href="{{ route('absensi.pilih') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Kembali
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

            <div class="bg-white shadow-sm rounded-lg p-6">

                <form method="GET" action="{{ route('absensi.form', $id_kelas) }}" class="mb-5 flex gap-2">
                    <input type="date" name="tanggal" value="{{ $tanggal }}"
                           class="border-gray-300 rounded-md shadow-sm">

                    <button class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                        Tampilkan
                    </button>
                </form>

                <form method="POST" action="{{ route('absensi.simpan') }}">
                    @csrf

                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                    <input type="hidden" name="id_kelas" value="{{ $id_kelas }}">

                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-3 text-left border-b">No</th>
                                    <th class="px-3 py-3 text-left border-b">Nama Siswa</th>
                                    <th class="px-3 py-3 text-left border-b">NIS/NISN</th>
                                    <th class="px-3 py-3 text-left border-b">Status</th>
                                    <th class="px-3 py-3 text-left border-b">Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($data as $i => $item)
                                    @php
                                        $statusLama = $item->absensi->status ?? 'hadir';
                                        $keteranganLama = $item->absensi->keterangan ?? '';
                                    @endphp

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-3 border-b">
                                            {{ $i + 1 }}
                                        </td>

                                        <td class="px-3 py-3 border-b font-medium">
                                            {{ $item->siswa->nama_lengkap }}
                                        </td>

                                        <td class="px-3 py-3 border-b text-gray-600">
                                            <div>NIS: {{ $item->siswa->nis ?: '-' }}</div>
                                            <div>NISN: {{ $item->siswa->nisn ?: '-' }}</div>
                                        </td>

                                        <td class="px-3 py-3 border-b">
                                            <select name="absensi[{{ $item->id }}]"
                                                    class="border-gray-300 rounded-md shadow-sm">
                                                <option value="hadir" @selected($statusLama === 'hadir')>Hadir</option>
                                                <option value="izin" @selected($statusLama === 'izin')>Izin</option>
                                                <option value="sakit" @selected($statusLama === 'sakit')>Sakit</option>
                                                <option value="alpha" @selected($statusLama === 'alpha')>Alpha</option>
                                            </select>
                                        </td>

                                        <td class="px-3 py-3 border-b">
                                            <input type="text"
                                                   name="keterangan[{{ $item->id }}]"
                                                   value="{{ $keteranganLama }}"
                                                   placeholder="Opsional"
                                                   class="w-full border-gray-300 rounded-md shadow-sm">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-6 text-center text-gray-500">
                                            Belum ada siswa pada kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5 flex gap-2">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan Absensi
                        </button>

                        <a href="{{ route('absensi.form', ['id_kelas' => $id_kelas, 'tanggal' => date('Y-m-d')]) }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                            Hari Ini
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>