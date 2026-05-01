<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Tenaga Pendidik
            </h2>

            <a href="{{ route('tenaga-pendidik.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="list-disc ml-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tenaga-pendidik.update', $guru->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No Urut</label>
                            <input type="number" name="no_urut" value="{{ old('no_urut', $guru->no_urut) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kode Guru</label>
                            <input type="text" name="kode_guru" value="{{ old('kode_guru', $guru->kode_guru) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gelar Depan</label>
                            <input type="text" name="gelar_depan" value="{{ old('gelar_depan', $guru->gelar_depan) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" value="{{ old('gelar_belakang', $guru->gelar_belakang) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Tanpa Gelar <span class="text-red-600">*</span></label>
                            <input type="text" name="nama_tanpa_gelar" value="{{ old('nama_tanpa_gelar', $guru->nama_tanpa_gelar) }}"
                                   required
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir Teks</label>
                            <input type="text" name="tanggal_lahir_teks" value="{{ old('tanggal_lahir_teks', $guru->tanggal_lahir_teks) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Pilih</option>
                                <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'P')>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Agama</label>
                            <input type="text" name="agama" value="{{ old('agama', $guru->agama) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan / Tugas</label>
                            <input type="text" name="jabatan_tugas" value="{{ old('jabatan_tugas', $guru->jabatan_tugas) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status Kepegawaian</label>
                            <input type="text" name="status_kepegawaian" value="{{ old('status_kepegawaian', $guru->status_kepegawaian) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">NIP / NUPTK / Pegawai ID</label>
                            <input type="text" name="nip_nuptk_pegawai_id" value="{{ old('nip_nuptk_pegawai_id', $guru->nip_nuptk_pegawai_id) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Golongan / Inpassing</label>
                            <input type="text" name="golongan_inpassing" value="{{ old('golongan_inpassing', $guru->golongan_inpassing) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">TMT Menjadi Guru/TU</label>
                            <input type="text" name="tmt_menjadi_guru_tu" value="{{ old('tmt_menjadi_guru_tu', $guru->tmt_menjadi_guru_tu) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ijazah Terakhir</label>
                            <input type="text" name="ijazah_terakhir" value="{{ old('ijazah_terakhir', $guru->ijazah_terakhir) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $guru->tahun_lulus) }}"
                                   class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                            <textarea name="jurusan" rows="2"
                                      class="mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('jurusan', $guru->jurusan) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Bidang Studi Diajarkan</label>
                            <textarea name="bidang_studi_diajarkan" rows="3"
                                      class="mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('bidang_studi_diajarkan', $guru->bidang_studi_diajarkan) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Alamat Rumah</label>
                            <textarea name="alamat_rumah" rows="3"
                                      class="mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('alamat_rumah', $guru->alamat_rumah) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="status_aktif" value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                       @checked(old('status_aktif', $guru->status_aktif))>
                                <span class="ml-2 text-sm text-gray-700">Status Aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Update
                        </button>

                        <a href="{{ route('tenaga-pendidik.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>