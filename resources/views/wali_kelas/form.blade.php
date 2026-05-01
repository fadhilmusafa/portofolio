<div class="md:col-span-2">
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Guru</label>
    <select name="id_tenaga_pendidik" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
        @foreach($guru as $item)
            <option value="{{ $item->id }}" @selected(old('id_tenaga_pendidik', $waliKelas->id_tenaga_pendidik ?? '') == $item->id)>
                {{ $item->nama_lengkap }}{{ $item->kode_guru ? ' - '.$item->kode_guru : '' }}
            </option>
        @endforeach
    </select>
    @error('id_tenaga_pendidik')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Rombel</label>
    <select name="id_kelas" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
        @foreach($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('id_kelas', $waliKelas->id_kelas ?? '') == $item->id)>{{ $item->nama_kelas }}</option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tahun Ajaran</label>
    <input name="tahun_ajaran" value="{{ old('tahun_ajaran', $waliKelas->tahun_ajaran ?? '2025/2026') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
</div>

<div>
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Semester</label>
    <select name="semester" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950" required>
        @foreach(['Ganjil', 'Genap'] as $semester)
            <option value="{{ $semester }}" @selected(old('semester', $waliKelas->semester ?? 'Ganjil') === $semester)>{{ $semester }}</option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tanggal Mulai</label>
    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $waliKelas->tanggal_mulai ?? now()->toDateString()) }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
</div>

<div>
    <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tanggal Selesai</label>
    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $waliKelas->tanggal_selesai ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
</div>

<label class="md:col-span-2 flex items-center gap-2 rounded-xl bg-slate-50 p-3 text-sm font-semibold dark:bg-slate-950">
    <input type="checkbox" name="status_aktif" value="1" class="rounded border-slate-300" @checked(old('status_aktif', $waliKelas->status_aktif ?? true))>
    <span>Jadikan wali kelas aktif pada periode ini</span>
</label>

<div class="md:col-span-2 flex justify-end gap-2 pt-2">
    <a href="{{ route('wali-kelas.index') }}" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-200">Batal</a>
    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm">Simpan</button>
</div>
