<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Pilih Kelas untuk Absensi</h2>
    </x-slot>

    <div class="p-6">
    Lihat Rekap Absensi
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
				<a href="{{ route('absensi.rekap') }}"
   class="inline-block mb-4 bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
</a>
            @foreach($kelas as $k)
                <a href="{{ route('absensi.form', $k->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded shadow text-center">
                    {{ $k->nama_kelas }}
                </a>
            @endforeach

        </div>
    </div>
</x-app-layout>