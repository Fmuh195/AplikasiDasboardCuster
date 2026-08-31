@extends('layouts.app')

@section('title', 'Dashboard Hasil Clustering')

@section('content')
<div class="pb-16">
    <!-- Header Title -->
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Hasil Final K-Means Clustering</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ringkasan profil wisatawan dari 4 klaster utama.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4" style="gap: 1.5rem; margin-bottom: 2.5rem;">
        @foreach($finalClusters as $cluster)
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cluster {{ $cluster['cluster'] }}</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($cluster['jumlah_data']) }} Data</h3>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-primary-50 dark:bg-primary-900/50 flex items-center justify-center text-primary-600 dark:text-primary-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Lokal:</span>
                        <span class="font-medium text-gray-900 dark:text-gray-200">{{ number_format($cluster['wisatawan_lokal'], 1) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Mancanegara:</span>
                        <span class="font-medium text-gray-900 dark:text-gray-200">{{ number_format($cluster['wisatawan_mancanegara'], 1) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-800">
                <p class="text-xs text-gray-500 mb-1">Karakteristik Dominan:</p>
                <p class="text-xs font-medium text-gray-900 dark:text-gray-200">{{ $cluster['jenis_hari_dominan'] }} | {{ $cluster['bulan_dominan'] }}</p>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 truncate" title="{{ $cluster['objek_wisata_dominan'] }}">{{ $cluster['objek_wisata_dominan'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Cluster Chart Section -->
    <div class="bg-white dark:bg-gray-900 p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800" style="margin-bottom: 3rem;">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Grafik Komposisi Wisatawan per Cluster</h3>
        <p class="text-sm text-gray-500 mb-6">Perbandingan jumlah wisatawan lokal dan mancanegara di setiap cluster.</p>
        <div id="clusterChart" class="w-full h-80"></div>
    </div>

    <!-- Pattern Analysis Section -->
    <div style="margin-bottom: 2rem;">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Kunjungan Wisatawan</h3>
        <p class="text-sm text-gray-500 mb-6">Analisis komprehensif mengenai 5 pola utama kunjungan wisatawan berdasarkan hasil K-Means Clustering.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3" style="gap: 2rem; row-gap: 2rem; column-gap: 2rem;">
            <!-- 1. Pola Weekday & Weekend -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/50 flex items-center justify-center text-blue-600 dark:text-blue-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Kunjungan Weekday dan Weekend</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Kunjungan pada hari <strong>Weekday</strong> (Cluster 0 & 2) menunjukkan rata-rata jumlah data yang konsisten tinggi, sebagian besar merupakan rombongan tur, kegiatan instansi, atau wisatawan terorganisir yang tidak terikat waktu libur. Sebaliknya, kunjungan <strong>Weekend</strong> (Cluster 1 & 3) didominasi oleh pergerakan wisatawan domestik dan rekreasi keluarga yang memanfaatkan akhir pekan untuk berkunjung ke kawasan pesisir dan taman hiburan air.
                    </p>
                </div>
            </div>
        

            <!-- 2. Pola Kunjungan Musiman -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Kunjungan Musiman</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Terdapat perbedaan tingkat kepadatan yang signifikan antar triwulan, di mana periode awal tahun <strong>Januari–Maret</strong> (Cluster 0 & 1) mengindikasikan musim dengan tingkat kunjungan sedang, sedangkan triwulan pertengahan tahun <strong>Juli–September</strong> (Cluster 2 & 3) mengalami puncak kepadatan kunjungan (Peak Season) seiring musim liburan sekolah nasional dan tren perjalanan wisatawan internasional.
                    </p>
                </div>
            </div>

            <!-- 3. Pola Pergerakan Wisatawan Lokal & Mancanegara -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/50 flex items-center justify-center text-purple-600 dark:text-purple-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Pergerakan Wisatawan Lokal dan Mancanegara</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Wisatawan <strong>Lokal</strong> secara konsisten menjadi kontributor utama jumlah kunjungan di seluruh cluster dengan rata-rata di atas 3.400 orang per klaster. Sementara pergerakan wisatawan <strong>Mancanegara</strong> menunjukkan pemusatan tertinggi pada Cluster 2 (rata-rata 650 orang), mengindikasikan bahwa wisatawan mancanegara memiliki kecenderungan memilih waktu liburan pada pertengahan tahun untuk mengunjungi destinasi bersejarah dan daya tarik bahari Kota Makassar.
                    </p>
                </div>
            </div>

            <!-- 4. Pola Komposisi Wisatawan yang Relatif Tetap -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/50 flex items-center justify-center text-amber-600 dark:text-amber-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Komposisi Wisatawan yang Relatif Tetap</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Proporsi rasio antara jumlah wisatawan lokal dan wisatawan mancanegara menunjukkan kestabilan komposisi yang relatif tetap di setiap pengelompokan cluster. Perbandingan ini menandakan bahwa peningkatan jumlah wisatawan domestik pada periode tertentu berbanding lurus secara proporsional dengan kehadiran wisatawan asing pada kelompok destinasi yang sama.
                    </p>
                </div>
            </div>

            <!-- 5. Pola Konsistensi Destinasi Unggulan -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col justify-between md:col-span-2 lg:col-span-2">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/50 flex items-center justify-center text-rose-600 dark:text-rose-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Analisis Pola Konsistensi Destinasi Unggulan</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed text-justify">
                        Objek wisata utama seperti Akkarena, Benteng Somba Opu, Bugis Waterpark, Fort Rotterdam, dan Pantai Losari secara konsisten muncul sebagai lokasi dominan di setiap klaster hasil pemodelan K-Means. Hal ini mengonfirmasi posisi strategis destinasi-destinasi unggulan tersebut sebagai magnet utama penarik arus wisatawan di Kota Makassar, baik pada hari kerja maupun akhir pekan sepanjang tahun.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const clusterData = @json($finalClusters);
        
        const categories = clusterData.map(c => 'Cluster ' + c.cluster);
        const lokalData = clusterData.map(c => c.wisatawan_lokal);
        const mancaData = clusterData.map(c => c.wisatawan_mancanegara);

        const options = {
            series: [{
                name: 'Wisatawan Lokal',
                data: lokalData
            }, {
                name: 'Wisatawan Mancanegara',
                data: mancaData
            }],
            chart: {
                type: 'bar',
                height: 350,
                fontFamily: 'Plus Jakarta Sans, sans-serif',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    borderRadius: 4
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: categories,
            },
            yaxis: {
                title: {
                    text: 'Rata-rata Kunjungan'
                }
            },
            fill: {
                opacity: 1
            },
            colors: ['#3b82f6', '#f59e0b'],
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val.toLocaleString('id-ID') + " Orang"
                    }
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#clusterChart"), options);
        chart.render();
    });
</script>
@endsection
