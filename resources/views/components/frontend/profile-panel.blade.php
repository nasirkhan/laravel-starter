@props(['heading' => ''])

<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100 dark:bg-gray-800 dark:ring-gray-700">
    @if ($heading)
        <h3 class="mb-3 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-500">
            {{ $heading }}
        </h3>
    @endif
    {{ $slot }}
</div>
