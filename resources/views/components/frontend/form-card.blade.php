{{-- Reusable bordered form card wrapper used on profile-edit and change-password pages. --}}
<div {{ $attributes->merge(['class' => 'mb-8 rounded-lg border border-gray-400 bg-white p-6 shadow-lg dark:border-gray-700 dark:bg-gray-800']) }}>
    {{ $slot }}
</div>
