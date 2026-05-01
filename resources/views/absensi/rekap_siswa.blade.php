<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Rekap Absensi Siswa</h2>
    </x-slot>

    <div class="p-6">
	<a href="{{ route('absensi.dashboard') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
    Dashboard Grafik
</a>

        <div class="grid grid-cols-3 gap-4 mb-5">
            <div class="bg-white p-4 rounded shadow">
                <p>Total Hari</p>
                <p class="text-2xl font-bold">{{ $total }}</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <p>Hadir</p>
                <p class="text-2xl font-bold text-green-600">{{ $hadir }}</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <p>Persentase</p>
                <p class="text-2xl font-bold text-blue-600">{{ $persen }}%</p>
            </div>
        </div>

        <table class="w-full border">
            <tr>
                <th>Tanggal</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>

            @foreach($data as $item)
                <tr>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->siswaKelas->kelas->nama_kelas }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->keterangan }}</td>
                </tr>
            @endforeach
        </table>

    </div>
</x-app-layout>