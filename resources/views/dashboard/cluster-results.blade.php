@extends('layouts.app')

@section('title', 'Hasil Clustering')

@section('content')
<div class="pb-16">
    <!-- Header Title -->
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Hasil Clustering K-Means</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ringkasan hasil pengelompokan pola kunjungan wisatawan.</p>
        </div>
    </div>

    <!-- Cluster Table Container -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden flex flex-col" style="margin-bottom: 3rem;">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Data Klaster (K = 4)</h3>
            <p class="text-sm text-gray-500 mt-1">Tabel detail karakteristik tiap-tiap klaster berdasarkan analisis 648 data.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-center">Cluster</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-right">Wisatawan Lokal (Rata-rata)</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-right">Wisatawan Mancanegara (Rata-rata)</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800 text-center">Jumlah Data</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Jenis Hari Dominan</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Bulan Dominan</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Objek Wisata Dominan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($clusters as $cluster)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="py-3 px-4 text-sm text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-white shadow-sm" style="background-color: {{ ['#10b981', '#3b82f6', '#f59e0b', '#8b5cf6'][$cluster['cluster']] ?? '#9ca3af' }}">
                                {{ $cluster['cluster'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 text-right font-mono">{{ number_format($cluster['lokal'], 1) }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400 text-right font-mono">{{ number_format($cluster['mancanegara'], 1) }}</td>
                        <td class="py-3 px-4 text-sm text-gray-900 dark:text-white font-semibold text-center font-mono">{{ $cluster['jumlah_data'] }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-700 dark:text-gray-300">{{ $cluster['jenis_hari'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">{{ $cluster['bulan'] }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">{{ $cluster['objek_wisata'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Explanation Section for Each Cluster -->
    <div style="margin-bottom: 2rem;">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Penjelasan Detail Hasil Clustering</h3>
        <p class="text-sm text-gray-500 mb-6">Analisis mendalam mengenai karakteristik dan pola kunjungan wisatawan pada masing-masing klaster.</p>

        <div class="grid grid-cols-1 md:grid-cols-2" style="gap: 2rem; row-gap: 2rem; column-gap: 2rem;">
            <!-- Cluster 0 -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold text-white bg-emerald-500 shadow-sm">
                            Cluster 0
                        </span>
                        <span class="text-xs font-medium text-gray-500">160 Data Kunjungan</span>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Kunjungan Lokal Tinggi Hari Kerja (Awal Tahun)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Cluster 0 mencakup 160 data kunjungan dengan rata-rata <strong>5.101,8 wisatawan lokal</strong> dan <strong>570,2 wisatawan mancanegara</strong>. Karakteristik utamanya ditandai oleh pergerakan wisatawan pada hari kerja (<strong>Weekday</strong>) di triwulan awal tahun (<strong>Januari, Februari, Maret</strong>). Objek wisata yang paling dominan pada kelompok ini meliputi <strong>Akkarena, Benteng Somba Opu, dan Bugis Waterpark</strong>. Cluster ini merepresentasikan pola kunjungan lokal yang sangat intensif pada hari kerja di masa awal tahun, seperti kunjungan rombongan instansi atau studi lapangan yang tidak terikat akhir pekan.
                    </p>
                </div>
            </div>

            <!-- Cluster 1 -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold text-white bg-blue-500 shadow-sm">
                            Cluster 1
                        </span>
                        <span class="text-xs font-medium text-gray-500">162 Data Kunjungan</span>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Kunjungan Rekreasi Akhir Pekan (Awal Tahun)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Cluster 1 mencakup 162 data kunjungan dengan rata-rata <strong>3.466,9 wisatawan lokal</strong> dan <strong>413,1 wisatawan mancanegara</strong>. Berbeda dengan Cluster 0, kelompok ini didominasi oleh pergerakan wisatawan pada akhir pekan (<strong>Weekend</strong>) pada periode bulan yang sama (<strong>Januari, Februari, Maret</strong>). Objek wisata utama yang dominan adalah <strong>Akkarena, Benteng Somba Opu, dan Bugis Waterpark</strong>. Cluster ini menggambarkan pola liburan keluarga dan rekreasi domestik skala menengah yang memanfaatkan waktu santai di akhir pekan pada awal tahun.
                    </p>
                </div>
            </div>

            <!-- Cluster 2 -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold text-white bg-amber-500 shadow-sm">
                            Cluster 2
                        </span>
                        <span class="text-xs font-medium text-gray-500">164 Data Kunjungan</span>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Puncak Kunjungan High Season & Mancanegara (Pertengahan Tahun)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Cluster 2 mencakup 164 data kunjungan dengan rata-rata <strong>5.463,9 wisatawan lokal</strong> dan <strong>650,0 wisatawan mancanegara</strong>—merupakan angka kunjungan tertinggi dan paling dominan dari seluruh klaster, khususnya untuk turis asing. Dominasi kunjungan terjadi pada hari kerja (<strong>Weekday</strong>) di triwulan pertengahan tahun (<strong>Juli, Agustus, September</strong>), yang didukung oleh objek wisata ikonik seperti <strong>Fort Rotterdam, Pantai Losari, dan Akkarena</strong>. Cluster ini mencerminkan puncak musim liburan (<em>Peak Season</em>), di mana kawasan bersejarah dan bahari Kota Makassar menjadi daya tarik magnetis bagi wisatawan internasional.
                    </p>
                </div>
            </div>

            <!-- Cluster 3 -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold text-white bg-purple-500 shadow-sm">
                            Cluster 3
                        </span>
                        <span class="text-xs font-medium text-gray-500">162 Data Kunjungan</span>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Kunjungan Liburan Akhir Pekan (Pertengahan Tahun)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Cluster 3 mencakup 162 data kunjungan dengan rata-rata <strong>3.806,0 wisatawan lokal</strong> dan <strong>443,1 wisatawan mancanegara</strong>. Karakteristik utama kelompok ini berada pada kunjungan akhir pekan (<strong>Weekend</strong>) di musim liburan pertengahan tahun (<strong>Juli, Agustus, September</strong>). Objek wisata dominan meliputi <strong>Akkarena, Benteng Somba Opu, dan Bugis Waterpark</strong>. Cluster ini menunjukkan lonjakan aktivitas wisata rekreasi keluarga yang tinggi di akhir pekan saat periode musim kemarau dan libur sekolah pertengahan tahun.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
