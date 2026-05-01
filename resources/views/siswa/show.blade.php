<x-app-layout>
    <x-slot name="header">
        <h2>Detail Siswa</h2>
    </x-slot>

    <div class="p-6">

        <p><b>Nama:</b> {{ $siswa->nama_lengkap }}</p>
        <p><b>NIS:</b> {{ $siswa->nis }}</p>
        <p><b>JK:</b> {{ $siswa->jenis_kelamin }}</p>
        <p><b>Alamat:</b> {{ $siswa->alamat }}</p>

    </div>
</x-app-layout>