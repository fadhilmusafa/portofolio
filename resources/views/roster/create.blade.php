<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Jadwal</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow-sm">
            <form method="POST" action="{{ route('roster.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @include('roster.form', ['jadwal' => null])
            </form>
        </div>
    </div>
</x-app-layout>
