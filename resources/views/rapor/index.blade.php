<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Rapor</h1><p class="text-sm text-slate-500 dark:text-slate-400">Generate, catatan, finalisasi, dan download rapor.</p></div></x-slot>
    @include('shared.flash')
    @if(auth()->user()->role !== 'kepsek')
        <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <form method="POST" action="{{ route('rapor.generate') }}" class="grid gap-3 md:grid-cols-4">
                @csrf
                <input name="id_kelas" placeholder="ID kelas (operator)" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <input name="tahun_ajaran" value="2025/2026" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                <select name="semester" class="rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"><option>Ganjil</option><option>Genap</option></select>
                <button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Generate</button>
            </form>
        </div>
    @endif
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400"><tr><th class="p-3 text-left">Siswa</th><th class="p-3">Kelas</th><th class="p-3">Periode</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">@forelse($data as $item)<tr><td class="p-3 font-bold">{{ $item->siswa->nama_lengkap ?? '-' }}</td><td class="p-3">{{ $item->kelas->nama_kelas ?? '-' }}</td><td class="p-3">{{ $item->tahun_ajaran }} / {{ $item->semester }}</td><td class="p-3 capitalize">{{ str_replace('_',' ',$item->status) }}</td><td class="p-3 text-right"><a class="font-semibold text-blue-600 dark:text-blue-300" href="{{ route('rapor.show', $item->id) }}">Buka</a></td></tr>@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada rapor.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="mt-4">{{ $data->links() }}</div>
    </div>
</x-app-layout>
