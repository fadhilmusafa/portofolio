<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Dashboard Absensi
                </h2>
                <p class="text-sm text-gray-500">
                    Grafik ringkasan absensi berdasarkan tanggal.
                </p>
                <a href="{{ route('absensi.export.raport', [
    'id_kelas' => $id_kelas,
    'bulan' => 5,
    'tahun' => 2026
]) }}"
class="bg-purple-600 text-white px-4 py-2 rounded">
    Export Raport
</a>
            </div>

            <a href="{{ route('absensi.rekap') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Rekap Absensi
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6 mb-5">
                <form method="GET" action="{{ route('absensi.dashboard') }}" class="flex gap-2">
                    <input type="date"
                           name="tanggal"
                           value="{{ $tanggal }}"
                           class="border-gray-300 rounded-md shadow-sm">

                    <button class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                        Tampilkan
                    </button>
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
                <h3 class="font-semibold text-lg mb-4">Grafik Absensi</h3>

                <div class="max-w-2xl">
                    <canvas id="absensiChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('absensiChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: [
                        {{ $summary['hadir'] }},
                        {{ $summary['izin'] }},
                        {{ $summary['sakit'] }},
                        {{ $summary['alpha'] }}
                    ],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.7)',
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(234, 179, 8, 0.7)',
                        'rgba(239, 68, 68, 0.7)'
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(59, 130, 246, 1)',
                        'rgba(234, 179, 8, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>