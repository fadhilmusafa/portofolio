<div>
    <label class="text-sm text-gray-600">Hari</label>
    <select name="hari" class="w-full border-gray-300 rounded" required>
        @foreach($hariList as $hari)
            <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? '') === $hari)>{{ $hari }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Jam ke</label>
    <input type="number" min="1" name="jam_ke" value="{{ old('jam_ke', $jadwal->jam_ke ?? 1) }}" class="w-full border-gray-300 rounded" required>
</div>
<div>
    <label class="text-sm text-gray-600">Mulai</label>
    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', isset($jadwal) ? substr((string) $jadwal->waktu_mulai, 0, 5) : '') }}" class="w-full border-gray-300 rounded">
</div>
<div>
    <label class="text-sm text-gray-600">Selesai</label>
    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', isset($jadwal) ? substr((string) $jadwal->waktu_selesai, 0, 5) : '') }}" class="w-full border-gray-300 rounded">
</div>
<div>
    <label class="text-sm text-gray-600">Kelas</label>
    <select name="id_kelas" class="w-full border-gray-300 rounded" required>
        @foreach($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('id_kelas', $jadwal->id_kelas ?? '') == $item->id)>{{ $item->nama_kelas }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Mata Pelajaran</label>
    <select name="id_mata_pelajaran" class="w-full border-gray-300 rounded" required>
        @foreach($mapel as $item)
            <option value="{{ $item->id }}" @selected(old('id_mata_pelajaran', $jadwal->id_mata_pelajaran ?? '') == $item->id)>{{ $item->nama_mapel }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Guru</label>
    <select name="id_tenaga_pendidik" class="w-full border-gray-300 rounded">
        <option value="">-</option>
        @foreach($guru as $item)
            <option value="{{ $item->id }}" @selected(old('id_tenaga_pendidik', $jadwal->id_tenaga_pendidik ?? '') == $item->id)>{{ $item->nama_lengkap }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Tahun Ajaran</label>
    <input name="tahun_ajaran" value="{{ old('tahun_ajaran', $jadwal->tahun_ajaran ?? '2025/2026') }}" class="w-full border-gray-300 rounded" required>
</div>
<div>
    <label class="text-sm text-gray-600">Semester</label>
    <select name="semester" class="w-full border-gray-300 rounded" required>
        @foreach(['Ganjil', 'Genap'] as $semester)
            <option value="{{ $semester }}" @selected(old('semester', $jadwal->semester ?? 'Ganjil') === $semester)>{{ $semester }}</option>
        @endforeach
    </select>
</div>
<label class="flex items-center gap-2 mt-6">
    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $jadwal->status_aktif ?? true))>
    <span>Aktif</span>
</label>
<div class="md:col-span-2 flex justify-end gap-2">
    <a href="{{ route('roster.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</div>
