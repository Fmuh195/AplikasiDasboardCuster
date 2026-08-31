@extends('layouts.app')

@section('title', 'Silhouette Score')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Evaluasi Klaster: Silhouette Score</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Nilai kohesi dan pemisahan klaster untuk k=2 hingga k=10.</p>
    </div>

    <!-- Keterangan dari Skripsi -->
    <div class="bg-primary-50 dark:bg-primary-900/20 p-5 rounded-2xl border border-primary-100 dark:border-primary-900/50">
        <h3 class="font-bold text-primary-800 dark:text-primary-300 mb-2">Penjelasan Hasil:</h3>
        <p class="text-sm text-primary-900 dark:text-primary-100 leading-relaxed mb-3">
            Berdasarkan tabel di bawah, Skor Siluet tertinggi diperoleh ketika <strong>k = 2</strong> dengan nilai <strong>0,6894</strong>. Ini menunjukkan bahwa pengelompokan menggunakan dua klaster memiliki kohesi tingkat tinggi dan klaster terbaik dibandingkan dengan jumlah klaster lainnya.
        </p>
        <p class="text-sm text-primary-900 dark:text-primary-100 leading-relaxed mb-3">
            Seiring bertambahnya jumlah klaster, Skor Siluet menurun. Skor Siluet adalah 0,5772 pada k = 3, kemudian menurun menjadi 0,4597 pada k = 4, dan terus menurun hingga mencapai 0,3503 pada k = 10.
        </p>
        <p class="text-sm font-semibold text-primary-900 dark:text-primary-100 leading-relaxed bg-white dark:bg-gray-900 p-3 rounded-xl shadow-sm inline-block">
            Kesimpulan: Hal ini menunjukkan bahwa seiring bertambahnya jumlah klaster, kualitas klaster cenderung menurun.
        </p>
    </div>

    <!-- Tabel Silhouette -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Jumlah Klaster (k)</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Silhouette Score</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($silhouetteData as $data)
                    <tr class="{{ isset($data['best']) && $data['best'] ? 'bg-primary-50 dark:bg-primary-900/10' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50' }} transition-colors">
                        <td class="py-3 px-4 text-sm font-medium {{ isset($data['best']) && $data['best'] ? 'text-primary-600 dark:text-primary-400' : 'text-gray-900 dark:text-gray-100' }}">
                            {{ $data['k'] }}
                            @if(isset($data['best']) && $data['best'])
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                    Skor Tertinggi
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $data['score'] }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Grafik Silhouette Score -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Visualisasi Grafik Silhouette Score</h3>
            <p class="text-sm text-gray-500 mt-1">Nilai tertinggi menunjukkan jumlah klaster optimal.</p>
        </div>
        <div class="p-6 flex justify-center bg-gray-50 dark:bg-gray-900/50">
            <img src="{{ asset('images/grafik_silhouette_score.png') }}" alt="Grafik Silhouette Score" class="max-w-full rounded-lg shadow-sm border border-gray-200 dark:border-gray-700" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-center text-gray-500 p-10 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl\'>Gambar tidak ditemukan. Pastikan ada file <code>public/images/grafik_silhouette_score.png</code>.</div>'">
        </div>
    </div>

</div>
@endsection
