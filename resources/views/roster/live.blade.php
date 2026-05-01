<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white">Roster Realtime</h1>
            <p class="text-sm text-slate-500">Roster interaktif dari file yang dikirim.</p>
        </div>
    </x-slot>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <iframe src="{{ asset('roster-live.html') }}" class="h-[calc(100vh-150px)] min-h-[720px] w-full" title="Roster Realtime"></iframe>
    </div>
</x-app-layout>
