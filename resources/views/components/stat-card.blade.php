@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => null,
    'color' => 'primary', // primary, accent, green, blue, amber, etc
    'trend' => null
])

@php
    $colorClasses = [
        'primary' => 'from-primary-500 to-primary-600 text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20',
        'accent' => 'from-accent-500 to-accent-600 text-accent-600 dark:text-accent-400 bg-accent-50 dark:bg-accent-900/20',
        'green' => 'from-emerald-500 to-emerald-600 text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20',
        'blue' => 'from-blue-500 to-blue-600 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20',
        'amber' => 'from-amber-500 to-amber-600 text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20',
    ];
    
    $selectedColor = $colorClasses[$color] ?? $colorClasses['primary'];
    $gradientParts = explode(' ', $selectedColor);
    $bgGradient = $gradientParts[0] . ' ' . $gradientParts[1];
    $textColor = $gradientParts[2] . ' ' . $gradientParts[3];
    $iconBg = $gradientParts[4] . ' ' . $gradientParts[5];
@endphp

<div class="glass-card p-6 flex flex-col relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
    <!-- Accent line -->
    <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b {{ $bgGradient }}"></div>
    
    <div class="flex justify-between items-start">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $title }}</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $value }}</h3>
            
            @if($subtitle || $trend)
                <div class="mt-2 flex items-center gap-2 text-sm">
                    @if($trend)
                        @php
                            $isPositive = str_starts_with($trend, '+');
                            $trendColor = $isPositive ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
                        @endphp
                        <span class="{{ $trendColor }} font-medium flex items-center">
                            @if($isPositive)
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            @else
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                            @endif
                            {{ $trend }}
                        </span>
                    @endif
                    @if($subtitle)
                        <span class="text-gray-400 dark:text-gray-500">{{ $subtitle }}</span>
                    @endif
                </div>
            @endif
        </div>
        
        @if($icon)
            <div class="p-3 rounded-2xl {{ $iconBg }} {{ $textColor }} transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                @if($icon === 'database')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                @elseif($icon === 'layers')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                @elseif($icon === 'refresh')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                @elseif($icon === 'users')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                @else
                    {!! $icon !!}
                @endif
            </div>
        @endif
    </div>
</div>
