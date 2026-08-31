@props(['type' => 'card'])

<div class="animate-pulse">
    @if($type === 'card')
        <div class="glass-card p-6 h-full">
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/3 mb-4"></div>
            <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-1/2 mb-2"></div>
            <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-1/4"></div>
        </div>
    @elseif($type === 'chart')
        <div class="glass-card p-6 h-full min-h-[300px] flex flex-col justify-end gap-2">
            <div class="flex items-end gap-2 h-48 w-full">
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-1/3"></div>
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-2/3"></div>
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-full"></div>
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-1/2"></div>
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-3/4"></div>
                <div class="w-1/6 bg-gray-200 dark:bg-gray-700 rounded-t h-1/4"></div>
            </div>
            <div class="h-px w-full bg-gray-200 dark:bg-gray-700 mt-2"></div>
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-full mt-2"></div>
        </div>
    @elseif($type === 'table')
        <div class="w-full">
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded mb-2 w-full"></div>
            @for($i=0; $i<5; $i++)
                <div class="h-12 bg-gray-100 dark:bg-gray-800 rounded mb-1 w-full opacity-{{ 100 - ($i * 15) }}"></div>
            @endfor
        </div>
    @else
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-full mb-2"></div>
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-5/6 mb-2"></div>
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-4/6"></div>
    @endif
</div>
