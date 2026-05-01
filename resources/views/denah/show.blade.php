<x-app-layout>
    <x-slot name="header"><div><h1 class="text-lg font-bold">{{ $denah->nama_denah }}</h1><p class="text-sm text-slate-500">{{ $denah->kelas->nama_kelas ?? '-' }}</p></div></x-slot>
    @include('shared.flash')
    <div class="rounded-2xl border bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-3 flex justify-between gap-2"><p class="text-sm text-slate-500">Geser meja, lalu klik Simpan.</p><button id="saveChart" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Simpan Denah</button></div>
        <div id="chart" class="relative h-[720px] overflow-auto rounded-2xl border bg-slate-50 dark:border-slate-800 dark:bg-slate-950">
            <div class="absolute left-6 top-4 rounded-xl bg-slate-900 px-6 py-2 text-sm font-bold text-white">PAPAN TULIS</div>
            @foreach($denah->items as $item)
                <div class="seat absolute cursor-move select-none rounded-xl border border-blue-200 bg-white p-2 text-xs shadow-sm" data-id="{{ $item->id }}" style="left:{{ $item->posisi_x }}px;top:{{ $item->posisi_y }}px;width:{{ $item->lebar }}px;height:{{ $item->tinggi }}px">
                    <div class="font-bold">{{ $item->label }}</div>
                    <div class="truncate text-slate-500">{{ $item->siswa->nama_lengkap ?? 'Kosong' }}</div>
                </div>
            @endforeach
        </div>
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
        document.getElementById('saveChart').onclick = async () => {
            const items = [...document.querySelectorAll('.seat')].map(el => ({ id: el.dataset.id, x: parseInt(el.style.left), y: parseInt(el.style.top) }));
            const res = await fetch(@json(route('denah.save', $denah->id)), { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) }, body: JSON.stringify({ items }) });
            alert(res.ok ? 'Denah tersimpan.' : 'Gagal menyimpan denah.');
        };
    </script>
</x-app-layout>
