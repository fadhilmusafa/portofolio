<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Tambah Siswa</h2>
    </x-slot>

    <div class="p-6">

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('siswa.store') }}">
            @csrf

            <input name="nama_lengkap" placeholder="Nama" class="border p-2 w-full mb-2">
            <input name="nis" placeholder="NIS" class="border p-2 w-full mb-2">
            <input name="nisn" placeholder="NISN" class="border p-2 w-full mb-2">

            <select name="jenis_kelamin" class="border p-2 w-full mb-2">
                <option value="">Pilih JK</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <input name="tempat_lahir" placeholder="Tempat Lahir" class="border p-2 w-full mb-2">
            <input type="date" name="tanggal_lahir" class="border p-2 w-full mb-2">

            <textarea name="alamat" placeholder="Alamat" class="border p-2 w-full mb-2"></textarea>

            <input name="nama_ayah" placeholder="Nama Ayah" class="border p-2 w-full mb-2">
            <input name="nama_ibu" placeholder="Nama Ibu" class="border p-2 w-full mb-2">
            <input name="no_hp_orang_tua" placeholder="No HP Orang Tua" class="border p-2 w-full mb-2">

            <button class="bg-blue-600 text-white px-4 py-2">Simpan</button>
        </form>

    </div>
</x-app-layout>