<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Profile
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- PROFILE USER --}}
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- DELETE --}}
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            {{-- ========================= --}}
            {{-- DATA GURU --}}
            {{-- ========================= --}}
            @if(auth()->user()->role === 'guru' && $tenagaPendidik)

                <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">
                            Data Tenaga Pendidik
                        </h3>

                        <button
                            onclick="alert('Hanya Operator yang bisa mengedit data tenaga pendidik. Silakan hubungi Operator.')"
                            class="bg-gray-400 text-white px-3 py-2 rounded cursor-not-allowed text-sm">
                            Edit
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">

                        @foreach($tenagaPendidik->getAttributes() as $field => $value)
                            <div class="border rounded-lg p-3 bg-gray-50 dark:bg-gray-700">

                                <div class="text-xs text-gray-500 uppercase mb-1">
                                    {{ str_replace('_', ' ', $field) }}
                                </div>

                                <div class="font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $value ?: '-' }}
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>