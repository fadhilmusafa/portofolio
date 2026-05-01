<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">Tahun Ajaran</h1><p class="text-sm text-slate-500">Kelola periode akademik aktif.</p></div></x-slot>
    @include('shared.flash')
    <div class="rounded-2xl border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex justify-end"><a href="{{ route('tahun-ajaran.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Tambah</a></div>
        <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Nama</th><th class="p-3">Mulai</th><th class="p-3">Selesai</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead><tbody class="divide-y">
            @forelse($data as $item)<tr><td class="p-3 font-bold">{{ $item->nama }}</td><td class="p-3">{{ $item->tanggal_mulai ?: '-' }}</td><td class="p-3">{{ $item->tanggal_selesai ?: '-' }}</td><td class="p-3">{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</td><td class="p-3 text-right"><a class="text-blue-600 font-semibold" href="{{ route('tahun-ajaran.edit', $item->id) }}">Edit</a></td></tr>@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada data.</td></tr>@endforelse
        </tbody></table></div>{{ $data->links() }}
    </div>
</x-app-layout>
