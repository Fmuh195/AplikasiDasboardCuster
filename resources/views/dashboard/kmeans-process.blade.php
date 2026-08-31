@extends('layouts.app')

@section('title', 'Visualisasi & Inisialisasi Centroid')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Proses K-Means & Visualisasi</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Inisialisasi centroid awal untuk 4 klaster berdasarkan data yang ternormalisasi dan Hasil Visualisasi.</p>
    </div>

    <!-- Inisialisasi Centroid -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="p-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="font-semibold text-gray-900 dark:text-white">Titik Awal (Inisialisasi Centroid)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Cluster</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Bulan</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Hari Weekday</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Hari Weekend</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Wisatawan Lokal</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Wisatawan Mancanegara</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($centroids as $centroid)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="py-3 px-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ $centroid['cluster'] }}
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $centroid['bulan'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $centroid['weekday'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $centroid['weekend'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $centroid['lokal'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $centroid['mancanegara'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Visualisasi Gambar -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden mt-6">
        <div class="p-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="font-semibold text-gray-900 dark:text-white">Visualisasi Hasil Clustering</h3>
            <p class="text-xs text-gray-500 mt-1">Gambar hasil plotting clustering dari Google Colab.</p>
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-gray-50 dark:bg-gray-900/50 min-h-[400px]">
            <!-- Image 1 -->
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/pca.png') }}" alt="Visualisasi PCA" class="max-w-full rounded-lg shadow-sm border border-gray-200 dark:border-gray-700" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-center text-gray-500 p-10 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl\'>Gambar tidak ditemukan.</div>'">
                <p class="mt-3 text-sm font-medium text-gray-600 dark:text-gray-300">Plot 2D / 3D (PCA)</p>
            </div>
            <!-- Image 2 -->
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/lokalM.png') }}" alt="Visualisasi Wisatawan" class="max-w-full rounded-lg shadow-sm border border-gray-200 dark:border-gray-700" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-center text-gray-500 p-10 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl\'>Gambar tidak ditemukan.</div>'">
                <p class="mt-3 text-sm font-medium text-gray-600 dark:text-gray-300">Sebaran Wisatawan Lokal & Mancanegara</p>
            </div>
            <!-- Image 3 -->
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/bulanan.png') }}" alt="Visualisasi Bulanan" class="max-w-full rounded-lg shadow-sm border border-gray-200 dark:border-gray-700" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-center text-gray-500 p-10 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl\'>Gambar tidak ditemukan.</div>'">
                <p class="mt-3 text-sm font-medium text-gray-600 dark:text-gray-300">Pola Kunjungan per Bulan</p>
            </div>
        </div>
    </div>
    
    
</div>
@endsection
