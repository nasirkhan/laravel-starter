@blaze(fold: true)
@props(['label' => null])

<div class="flex items-center gap-3">
    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
    @if($label)
        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</span>
    @endif
    <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700"></div>
</div>
