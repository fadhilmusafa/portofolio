<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold">Rapor {{ $rapor->siswa->nama_lengkap ?? '-' }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $rapor->kelas->nama_kelas ?? '-' }} · {{ $rapor->tahun_ajaran }} / {{ $rapor->semester }} · {{ $rapor->status }}</p>
        </div>
    </x-slot>
    @include('shared.flash')

    <div class="grid gap-4 lg:grid-cols-[1fr_340px]">
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                <div class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><span class="text-slate-500">Nama Siswa</span><div class="font-bold">{{ $rapor->siswa->nama_lengkap ?? '-' }}</div></div>
                    <div><span class="text-slate-500">Kelas</span><div class="font-bold">{{ $rapor->kelas->nama_kelas ?? '-' }}</div></div>
                    <div><span class="text-slate-500">NIS/NISN</span><div class="font-bold">{{ $rapor->siswa->nis ?? '-' }} / {{ $rapor->siswa->nisn ?? '-' }}</div></div>
                    <div><span class="text-slate-500">Status Rapor</span><div class="font-bold capitalize">{{ str_replace('_', ' ', $rapor->status) }}</div></div>
                </div>
            </div>
            <div class="overflow-x-auto p-5">
                <h2 class="mb-3 font-black">A. Capaian Nilai</h2>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                        <tr><th class="p-3">Mata Pelajaran</th><th class="p-3 text-right">Rata-rata</th><th class="p-3">Detail</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($rekapNilai as $row)
                            <tr>
                                <td class="p-3 font-bold">{{ $row['mapel'] }}</td>
                                <td class="p-3 text-right font-black">{{ $row['nilai'] }}</td>
                                <td class="p-3 text-slate-500">{{ $row['detail']->map(fn($nilai, $jenis) => $jenis.': '.$nilai)->implode(' · ') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-8 text-center text-slate-500">Belum ada nilai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <h2 class="mb-3 mt-6 font-black">B. Kehadiran</h2>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alfa'] as $key => $label)
                        <div class="rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                            <div class="text-xs text-slate-500">{{ $label }}</div>
                            <div class="text-2xl font-black">{{ $absensi[$key] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-3 rounded-xl p-3 text-sm font-bold {{ $missing ? 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-200' : 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' }}">Nilai belum lengkap: {{ $missing }}</div>
                <form method="POST" action="{{ route('rapor.note', $rapor->id) }}" class="grid gap-2">
                    @csrf
                    <label class="text-sm font-bold">Catatan Wali Kelas</label>
                    <textarea name="catatan" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" rows="5">{{ $rapor->catatan->catatan ?? '' }}</textarea>
                    @if(auth()->user()->role !== 'kepsek')
                        <button class="rounded-xl bg-slate-950 px-4 py-2 font-bold text-white dark:bg-white dark:text-slate-950">Simpan Catatan</button>
                    @endif
                </form>
                @if(auth()->user()->role !== 'kepsek')
                    <form method="POST" action="{{ route('rapor.finalize', $rapor->id) }}" class="mt-3">@csrf <button class="w-full rounded-xl bg-blue-600 px-4 py-2 font-bold text-white hover:bg-blue-700">Finalkan Rapor</button></form>
                @endif
                <a href="{{ route('rapor.download', $rapor->id) }}" class="mt-3 block rounded-xl border border-blue-200 px-4 py-2 text-center font-bold text-blue-700 hover:bg-blue-50 dark:border-blue-900 dark:text-blue-200 dark:hover:bg-blue-950">Download Rapor</a>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="font-black">Tanda Tangan Virtual</h2>
                @if($rapor->wali_signature_data)
                    <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-950">
                        <img src="{{ $rapor->wali_signature_data }}" alt="Tanda tangan wali kelas" class="h-24 max-w-full object-contain">
                        <div class="text-xs text-slate-500">{{ $rapor->wali_signature_name }} · {{ optional($rapor->wali_signed_at)->format('d/m/Y H:i') }}</div>
                    </div>
                @endif
                @if(auth()->user()->role !== 'kepsek')
                    <form id="signatureForm" method="POST" action="{{ route('rapor.sign', $rapor->id) }}" class="mt-3 grid gap-3">
                        @csrf
                        <input name="signature_name" id="signatureName" value="{{ auth()->user()->nama_lengkap ?? auth()->user()->nama_pengguna }}" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <canvas id="signatureCanvas" width="520" height="180" class="h-36 w-full rounded-xl border border-slate-300 bg-white"></canvas>
                        <input type="hidden" name="signature_data" id="signatureData">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" id="autoSign" class="rounded-xl bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-100">Klik TTD</button>
                            <button class="rounded-xl bg-blue-600 px-3 py-2 text-sm font-bold text-white">Simpan TTD</button>
                        </div>
                    </form>
                @endif
            </div>
        </aside>
    </div>

    <script>
        const canvas = document.getElementById('signatureCanvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            const fillSignature = () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.strokeStyle = '#0f172a';
                ctx.lineWidth = 3;
                ctx.font = 'italic 42px Georgia';
                ctx.fillStyle = '#0f172a';
                ctx.fillText(document.getElementById('signatureName').value || 'Wali Kelas', 54, 98);
                ctx.beginPath();
                ctx.moveTo(42, 124);
                ctx.bezierCurveTo(150, 150, 330, 108, 470, 132);
                ctx.stroke();
            };
            document.getElementById('autoSign').onclick = fillSignature;
            document.getElementById('signatureForm').onsubmit = () => {
                if (!document.getElementById('signatureData').value) fillSignature();
                document.getElementById('signatureData').value = canvas.toDataURL('image/png');
            };
        }
    </script>
</x-app-layout>
