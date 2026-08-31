@props(['label'])

@php
    $colorClass = 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200 border-gray-200 dark:border-gray-700';
    $text = 'Cluster ' . $label;
    
    if ($label == 0) {
        $colorClass = 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 dark:border-emerald-800';
    } elseif ($label == 1) {
        $colorClass = 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:border-blue-800';
    } elseif ($label == 2) {
        $colorClass = 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-400 dark:border-amber-800';
    }
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $colorClass }}">
    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ str_replace('text-', 'bg-', explode(' ', $colorClass)[1]) }}"></span>
    {{ $text }}
</span>
