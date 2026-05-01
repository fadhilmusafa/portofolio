<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div><h1 class="text-lg font-bold">Nilai Siswa</h1><p class="text-sm text-slate-500">Guru hanya melihat dan menginput assignment yang diampu.</p></div>
            @if(in_array(auth()->user()->role, ['operator', 'guru']))<a href="{{ route('nilai.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Input Nilai</a>@endif
        </div>
    </x-slot>
    @include('shared.flash')
    <div class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-3">
        <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Total</p><p class="text-2xl font-black">{{ $data->total() }}</p></div>
        <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Rata-rata</p><p class="text-2xl font-black">{{ $rataRata ? number_format($rataRata, 2) : '-' }}</p></div>
        <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-bold text-slate-400">Status</p><p class="text-2xl font-black text-emerald-600">Aktif</p></div>
    </div>
    <div class="rounded-2xl border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" class="mb-5 grid grid-cols-1 gap-3 md:grid-cols-5">
            <select name="id_kelas" class="rounded-xl border-slate-300"><option value="">Semua kelas</option>@foreach($kelasList as $kelas)<option value="{{ $kelas->id }}" @selected(request('id_kelas') == $kelas->id)>{{ $kelas->nama_kelas }}</option>@endforeach</select>
            <select name="id_mata_pelajaran" class="rounded-xl border-slate-300"><option value="">Semua mapel</option>@foreach($mapelList as $mapel)<option value="{{ $mapel->id }}" @selected(request('id_mata_pelajaran') == $mapel->id)>{{ $mapel->nama_mapel }}</option>@endforeach</select>
            <input name="tahun_ajaran" value="{{ request('tahun_ajaran') }}" placeholder="2025/2026" class="rounded-xl border-slate-300">
            <select name="semester" class="rounded-xl border-slate-300"><option value="">Semua semester</option><option value="Ganjil" @selected(request('semester') === 'Ganjil')>Ganjil</option><option value="Genap" @selected(request('semester') === 'Genap')>Genap</option></select>
            <button class="rounded-xl bg-slate-900 px-4 py-2 font-bold text-white">Filter</button>
        </form>
        <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Siswa</th><th class="p-3">Kelas</th><th class="p-3">Mapel</th><th class="p-3">Jenis</th><th class="p-3">Nilai</th><th class="p-3">Status</th><th class="p-3 text-right">Aksi</th></tr></thead><tbody class="divide-y">
            @forelse($data as $nilai)<tr><td class="p-3 font-bold">{{ $nilai->siswa->nama_lengkap ?? '-' }}</td><td class="p-3">{{ $nilai->kelas->nama_kelas ?? '-' }}</td><td class="p-3">{{ $nilai->mataPelajaran->nama_mapel ?? '-' }}</td><td class="p-3">{{ $nilai->jenisNilai->nama_jenis ?? '-' }}</td><td class="p-3 font-black">{{ number_format($nilai->nilai, 2) }}</td><td class="p-3">{{ $nilai->status }}</td><td class="p-3 text-right whitespace-nowrap">@if($nilai->status !== 'locked')<a href="{{ route('nilai.edit', $nilai->id) }}" class="font-semibold text-blue-600">Edit</a>@endif @if($nilai->status === 'draft')<form method="POST" action="{{ route('nilai.submit', $nilai->id) }}" class="inline">@csrf<button class="ml-2 font-semibold text-emerald-600">Submit</button></form>@endif @if(auth()->user()->role === 'operator')<form method="POST" action="{{ route('nilai.lock', $nilai->id) }}" class="inline">@csrf<button class="ml-2 font-semibold text-slate-700">Lock</button></form><form method="POST" action="{{ route('nilai.reopen', $nilai->id) }}" class="inline">@csrf<button class="ml-2 font-semibold text-amber-600">Reopen</button></form>@endif</td></tr>@empty<tr><td colspan="7" class="p-8 text-center text-slate-500">Nilai belum tersedia.</td></tr>@endforelse
        </tbody></table></div>{{ $data->links() }}
    </div>
</x-app-layout>
