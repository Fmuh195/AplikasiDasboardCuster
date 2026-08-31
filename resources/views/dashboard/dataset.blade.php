@extends('layouts.app')

@section('title', 'Dataset')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Dataset Pariwisata</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Data mentah kunjungan wisatawan Kota Makassar.</p>
        </div>
        <a href="{{ route('dataset.download') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Download Dataset (CSV)
        </a>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden flex flex-col h-[calc(100vh-14rem)]">
        
        <div class="p-4 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30 flex justify-between items-center shrink-0">
            <h3 class="font-semibold text-gray-800 dark:text-gray-200">Tabel Data</h3>
            <span class="text-sm text-gray-500">{{ $dataset->total() }} total data</span>
        </div>

        <div class="overflow-x-auto flex-1 p-0 m-0">
            <table class="w-full text-left border-collapse min-w-max">
                <thead class="sticky top-0 bg-gray-50 dark:bg-gray-800 z-10 shadow-sm">
                    <tr>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">No.</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Objek Wisata</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Tahun</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Bulan</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Jenis Hari</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-right">Lokal</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-right">Mancanegara</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-right">Total</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-center">Cluster</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                    @forelse($dataset as $index => $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $dataset->firstItem() + $index }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $row->objek_wisata }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">{{ $row->tahun }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">{{ $row->bulan }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $row->jenis_hari === 'Weekend' ? 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                {{ $row->jenis_hari }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 text-right font-mono">{{ number_format($row->wisatawan_lokal) }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 text-right font-mono">{{ number_format($row->wisatawan_mancanegara) }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-900 dark:text-gray-200 text-right font-mono">{{ number_format($row->total_kunjungan) }}</td>
                        <td class="py-3 px-4 text-sm text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-700 shadow-sm">
                                C{{ $row->cluster_label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-gray-500 dark:text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p>Tidak ada data ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($dataset->hasPages())
        <div class="p-4 border-t border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 shrink-0">
            {{ $dataset->links() }}
        </div>
        @endif
        
    </div>
</div>
@endsection
