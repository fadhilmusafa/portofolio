<div>
    <label class="text-sm text-gray-600">Siswa</label>
    <select name="id_siswa" class="w-full border-gray-300 rounded" required>
        @foreach($siswa as $item)
            <option value="{{ $item->id }}" @selected(old('id_siswa', $mapping->id_siswa ?? '') == $item->id)>{{ $item->nama_lengkap }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Kelas</label>
    <select name="id_kelas" class="w-full border-gray-300 rounded" required>
        @foreach($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('id_kelas', $mapping->id_kelas ?? '') == $item->id)>{{ $item->nama_kelas }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="text-sm text-gray-600">Tahun Ajaran</label>
    <input name="tahun_ajaran" value="{{ old('tahun_ajaran', $mapping->tahun_ajaran ?? '2025/2026') }}" class="w-full border-gray-300 rounded" required>
</div>
<div>
    <label class="text-sm text-gray-600">Semester</label>
    <select name="semester" class="w-full border-gray-300 rounded" required>
        @foreach(['Ganjil', 'Genap'] as $semester)
            <option value="{{ $semester }}" @selected(old('semester', $mapping->semester ?? 'Ganjil') === $semester)>{{ $semester }}</option>
        @endforeach
    </select>
</div>
<label class="flex items-center gap-2">
    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $mapping->status_aktif ?? true))>
    <span>Jadikan kelas aktif siswa</span>
</label>
<div class="md:col-span-2 flex justify-end gap-2">
    <a href="{{ route('siswa-kelas.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
</div>
