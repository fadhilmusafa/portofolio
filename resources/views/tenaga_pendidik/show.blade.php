<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Tenaga Pendidik
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('tenaga-pendidik.edit', $guru->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Edit
                </a>

                <a href="{{ route('tenaga-pendidik.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Nama Lengkap</p>
                        <p class="font-semibold">{{ $guru->nama_lengkap ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kode Guru</p>
                        <p class="font-semibold">{{ $guru->kode_guru ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tempat Lahir</p>
                        <p class="font-semibold">{{ $guru->tempat_lahir ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Lahir</p>
                        <p class="font-semibold">{{ $guru->tanggal_lahir_teks ?: $guru->tanggal_lahir ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jenis Kelamin</p>
                        <p class="font-semibold">{{ $guru->jenis_kelamin ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Agama</p>
                        <p class="font-semibold">{{ $guru->agama ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jabatan / Tugas</p>
                        <p class="font-semibold">{{ $guru->jabatan_tugas ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status Kepegawaian</p>
                        <p class="font-semibold">{{ $guru->status_kepegawaian ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">NIP / NUPTK / Pegawai ID</p>
                        <p class="font-semibold">{{ $guru->nip_nuptk_pegawai_id ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Golongan / Inpassing</p>
                        <p class="font-semibold">{{ $guru->golongan_inpassing ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">TMT Menjadi Guru/TU</p>
                        <p class="font-semibold">{{ $guru->tmt_menjadi_guru_tu ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Ijazah Terakhir</p>
                        <p class="font-semibold">{{ $guru->ijazah_terakhir ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tahun Lulus</p>
                        <p class="font-semibold">{{ $guru->tahun_lulus ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status Aktif</p>
                        <p class="font-semibold">
                            @if($guru->status_aktif)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-600">Nonaktif</span>
                            @endif
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-gray-500">Jurusan</p>
                        <p class="font-semibold">{{ $guru->jurusan ?: '-' }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-gray-500">Bidang Studi Diajarkan</p>
                        <p class="font-semibold whitespace-pre-line">{{ $guru->bidang_studi_diajarkan ?: '-' }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-gray-500">Alamat Rumah</p>
                        <p class="font-semibold whitespace-pre-line">{{ $guru->alamat_rumah ?: '-' }}</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>