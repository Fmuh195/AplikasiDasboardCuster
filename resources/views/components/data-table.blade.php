@props(['id', 'headers', 'searchable' => true, 'filter' => false])

<div class="glass-card overflow-hidden flex flex-col">
    @if($searchable || $filter)
    <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row gap-4 items-center justify-between bg-gray-50/50 dark:bg-gray-800/20">
        @if($searchable)
        <div class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="{{ $id }}-search" placeholder="Cari data..." class="block w-full pl-10 pr-3 py-2 border border-gray-200 dark:border-gray-700 rounded-lg leading-5 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-shadow">
        </div>
        @endif
        
        @if($filter)
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <label class="text-sm text-gray-500 dark:text-gray-400 font-medium">Filter:</label>
            <select id="{{ $id }}-filter" class="block w-full pl-3 pr-10 py-2 text-base border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="all">Semua Cluster</option>
                <option value="0">Cluster 0</option>
                <option value="1">Cluster 1</option>
                <option value="2">Cluster 2</option>
            </select>
        </div>
        @endif
    </div>
    @endif

    <div class="overflow-x-auto w-full">
        <table id="{{ $id }}" class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 w-full text-left border-collapse">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    @foreach($headers as $header)
                        @php
                            $isSortable = is_array($header) ? ($header['sortable'] ?? true) : true;
                            $label = is_array($header) ? $header['label'] : $header;
                            $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                        @endphp
                        <th scope="col" class="px-6 py-3 text-{{ $align }} text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider {{ $isSortable ? 'cursor-pointer select-none hover:text-gray-700 dark:hover:text-gray-200 group' : '' }}" {!! $isSortable ? 'data-sortable="true"' : '' !!}>
                            <div class="flex items-center gap-1 {{ $align === 'right' ? 'justify-end' : ($align === 'center' ? 'justify-center' : '') }}">
                                {{ $label }}
                                @if($isSortable)
                                    <span class="text-gray-300 dark:text-gray-600 group-hover:text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </span>
                                @endif
                            </div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-900/30 divide-y divide-gray-100 dark:divide-gray-800/50 text-sm">
                {{ $slot }}
            </tbody>
        </table>
    </div>
    
    <!-- Table Footer / Pagination placeholder if needed -->
    <div class="px-6 py-3 border-t border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/20 text-xs text-gray-500 dark:text-gray-400 flex justify-between items-center">
        <span id="{{ $id }}-count">Menampilkan data</span>
    </div>
</div>

@if($searchable || $filter)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.initDataTable === 'function') {
            window.initDataTable('{{ $id }}', '{{ $id }}-search', '{{ $id }}-filter');
            
            // Initial count
            const table = document.getElementById('{{ $id }}');
            if (table) {
                const countSpan = document.getElementById('{{ $id }}-count');
                if(countSpan) countSpan.textContent = `Total ${table.querySelectorAll('tbody tr').length} baris`;
            }
        }
    });
</script>
@endif
