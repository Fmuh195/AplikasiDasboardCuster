@props(['number', 'title', 'description', 'active' => false])

<div class="relative pl-8 sm:pl-12 py-4 group">
    <!-- Vertical Line -->
    <div class="absolute left-[11px] sm:left-[19px] top-10 bottom-[-16px] w-0.5 bg-gray-200 dark:bg-gray-700 group-last:hidden"></div>
    
    <!-- Number Circle -->
    <div class="absolute left-0 sm:left-2 top-4 w-6 h-6 sm:w-9 sm:h-9 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm shadow-sm transition-colors duration-300 z-10
        {{ $active ? 'bg-primary-500 text-white ring-4 ring-primary-100 dark:ring-primary-900/30' : 'bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 group-hover:border-primary-300 dark:group-hover:border-primary-700' }}">
        {{ $number }}
    </div>
    
    <!-- Content Card -->
    <div class="glass-card p-4 sm:p-5 transition-transform duration-300 group-hover:-translate-y-1 {{ $active ? 'border-primary-200 dark:border-primary-800/50 shadow-primary-500/10' : '' }}">
        <h4 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100 mb-1 {{ $active ? 'text-primary-600 dark:text-primary-400' : '' }}">
            {{ $title }}
        </h4>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $description }}
        </p>
        
        @if(isset($slot) && $slot->isNotEmpty())
            <div class="mt-4 p-3 bg-gray-50/50 dark:bg-gray-800/30 rounded-lg border border-gray-100 dark:border-gray-700/50 text-sm">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
