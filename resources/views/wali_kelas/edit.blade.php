<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Edit Wali Kelas</h1>
            <p class="text-sm text-slate-500">Perbarui penugasan wali kelas pada periode akademik.</p>
        </div>
    </x-slot>

    <section class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('wali-kelas.update', $waliKelas->id) }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            @include('wali_kelas.form')
        </form>
    </section>
</x-app-layout>
