@props(['title', 'description' => null, 'id', 'height' => '400px'])

<div class="glass-card flex flex-col h-full animate-slide-up">
    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
        @if($description)
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $description }}</p>
        @endif
    </div>
    <div class="p-6 flex-1 flex flex-col relative min-h-[250px]">
        <!-- Canvas/Chart Container -->
        <div class="w-full relative flex-1" style="min-height: {{ $height }}">
            <canvas id="{{ $id }}"></canvas>
            <div id="{{ $id }}-plotly" class="w-full h-full absolute inset-0 hidden"></div>
        </div>
    </div>
</div>
