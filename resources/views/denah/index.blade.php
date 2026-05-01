<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Denah Kelas</h1><p class="text-sm text-slate-500">Drag-and-drop tempat duduk siswa.</p></div></x-slot>
    @include('shared.flash')
    <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex justify-end"><a href="{{ route('denah.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Buat Denah</a></div>
        <div class="grid gap-3 md:grid-cols-3">@forelse($data as $item)<a href="{{ route('denah.show', $item->id) }}" class="rounded-2xl border p-4 hover:bg-blue-50 dark:border-slate-800"><div class="font-bold">{{ $item->nama_denah }}</div><div class="text-sm text-slate-500">{{ $item->kelas->nama_kelas ?? '-' }} · {{ $item->tahun_ajaran }} / {{ $item->semester }}</div></a>@empty<div class="p-8 text-slate-500">Belum ada denah.</div>@endforelse</div>{{ $data->links() }}
    </div>
</x-app-layout>
