<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold">{{ $denah->nama_denah }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $denah->kelas->nama_kelas ?? '-' }} · {{ $siswa->count() }} siswa · 2 siswa per meja</p>
        </div>
    </x-slot>
    @include('shared.flash')
    <div class="grid gap-4 lg:grid-cols-[1fr_280px]">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Geser meja, lalu simpan posisi.</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Siswa yang belum punya kursi otomatis dimasukkan saat halaman dibuka.</p>
                </div>
                @if(auth()->user()->role !== 'kepsek')
                    <button id="saveChart" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-700">Simpan Denah</button>
                @endif
            </div>
            <div id="chart" class="relative h-[760px] overflow-auto rounded-2xl border border-slate-200 bg-[linear-gradient(90deg,#e2e8f0_1px,transparent_1px),linear-gradient(#e2e8f0_1px,transparent_1px)] bg-[size:28px_28px] dark:border-slate-800 dark:bg-[linear-gradient(90deg,#1e293b_1px,transparent_1px),linear-gradient(#1e293b_1px,transparent_1px)]">
                <div class="absolute left-1/2 top-5 -translate-x-1/2 rounded-xl bg-slate-950 px-12 py-2 text-xs font-black uppercase tracking-wide text-white shadow-sm dark:bg-slate-100 dark:text-slate-950">Papan Tulis</div>
                @foreach($denah->items->where('tipe_item', '!=', 'meja') as $item)
                    <div class="absolute select-none rounded-xl border border-slate-300 bg-slate-100 p-2 text-center text-xs font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200" style="left:{{ $item->posisi_x }}px;top:{{ $item->posisi_y }}px;width:{{ $item->lebar }}px;height:{{ $item->tinggi }}px">{{ $item->label ?: strtoupper($item->tipe_item) }}</div>
                @endforeach
                @foreach($denah->items->where('tipe_item', 'meja') as $item)
                    <div class="seat absolute cursor-move select-none rounded-xl border border-blue-200 bg-white p-2 text-xs shadow-sm ring-1 ring-blue-50 dark:border-blue-900 dark:bg-slate-950 dark:ring-blue-950" data-id="{{ $item->id }}" style="left:{{ $item->posisi_x }}px;top:{{ $item->posisi_y }}px;width:{{ max($item->lebar, 148) }}px;height:{{ max($item->tinggi, 76) }}px">
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <span class="font-black text-blue-700 dark:text-blue-300">{{ $item->label }}</span>
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-200">2 kursi</span>
                        </div>
                        <div class="grid gap-1">
                            <div class="truncate rounded-lg bg-slate-50 px-2 py-1 font-semibold text-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ $item->siswa->nama_lengkap ?? 'Kosong' }}</div>
                            <div class="truncate rounded-lg bg-slate-50 px-2 py-1 font-semibold text-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ $item->siswaKedua->nama_lengkap ?? 'Kosong' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <aside class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-bold">Daftar Siswa</h2>
            <div class="mt-3 max-h-[720px] space-y-2 overflow-auto pr-1">
                @foreach($siswa as $row)
                    <div class="rounded-xl border border-slate-100 px-3 py-2 text-sm dark:border-slate-800">
                        <div class="font-semibold text-slate-800 dark:text-slate-100">{{ $row->siswa->nama_lengkap ?? '-' }}</div>
                        <div class="text-xs text-slate-500">NIS {{ $row->siswa->nis ?? '-' }}</div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
    <script>
        const chart = document.getElementById('chart');
        let dragged = null, offsetX = 0, offsetY = 0;
        document.querySelectorAll('.seat').forEach(el => {
            el.addEventListener('pointerdown', e => {
                dragged = el; offsetX = e.offsetX; offsetY = e.offsetY; el.setPointerCapture(e.pointerId);
            });
            el.addEventListener('pointermove', e => {
                if (!dragged || dragged !== el) return;
                const rect = chart.getBoundingClientRect();
                el.style.left = Math.max(0, e.clientX - rect.left + chart.scrollLeft - offsetX) + 'px';
                el.style.top = Math.max(0, e.clientY - rect.top + chart.scrollTop - offsetY) + 'px';
            });
            el.addEventListener('pointerup', () => dragged = null);
        });
        const saveButton = document.getElementById('saveChart');
        if (saveButton) {
            saveButton.onclick = async () => {
                const items = [...document.querySelectorAll('.seat')].map(el => ({ id: el.dataset.id, x: parseInt(el.style.left), y: parseInt(el.style.top) }));
                const res = await fetch(@json(route('denah.save', $denah->id)), { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) }, body: JSON.stringify({ items }) });
                alert(res.ok ? 'Denah tersimpan.' : 'Gagal menyimpan denah.');
            };
        }
    </script>
</x-app-layout>
