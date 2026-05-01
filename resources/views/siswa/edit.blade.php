<x-app-layout>
    <x-slot name="header">
        <h2>Edit Siswa</h2>
    </x-slot>

    <div class="p-6">

        <form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
            @csrf
            @method('PUT')

            <input name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" class="border p-2 w-full mb-2">
            <input name="nis" value="{{ $siswa->nis }}" class="border p-2 w-full mb-2">

            <button class="bg-blue-600 text-white px-4 py-2">Update</button>
        </form>

    </div>
</x-app-layout>