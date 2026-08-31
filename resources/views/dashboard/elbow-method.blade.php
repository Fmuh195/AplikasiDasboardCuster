@extends('layouts.app')

@section('title', 'Elbow Method')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Penentuan Klaster: Elbow Method</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Nilai WCSS (Within-Cluster Sum of Squares) untuk k=1 hingga k=10.</p>
    </div>

    <!-- Keterangan dari Skripsi -->
    <div class="bg-primary-50 dark:bg-primary-900/20 p-5 rounded-2xl border border-primary-100 dark:border-primary-900/50">
        <h3 class="font-bold text-primary-800 dark:text-primary-300 mb-2">Penjelasan Hasil:</h3>
        <p class="text-sm text-primary-900 dark:text-primary-100 leading-relaxed mb-3">
            Tabel di bawah menampilkan nilai <strong>Within-Cluster Sum of Squares (WCSS)</strong> yang diperoleh dari proses penghitungan jumlah klaster (k) dari k = 1 hingga k = 10. Metode WCSS digunakan untuk menentukan tingkat variabilitas data di setiap klaster. Seiring dengan penurunan nilai WCSS, jarak antara data dan centroid kelas meningkat, sehingga menghasilkan klaster yang lebih kompleks.
        </p>
        <p class="text-sm text-primary-900 dark:text-primary-100 leading-relaxed mb-3">
            Menurut tabel, nilai WCSS menurun secara signifikan dari 418,5337 pada k = 1 menjadi 91,5784 pada k = 2. Selanjutnya, penurunan terus terjadi, mencapai 67,4247 pada k = 3 dan 43,2749 pada k = 4. Setelah k = 4, penurunan WCSS masih ada, tetapi relatif lebih kecil dibandingkan penurunan sebelumnya, yang berkisar dari 36,7339 pada k = 5 hingga 21,6530 pada k = 10.
        </p>
        <p class="text-sm font-semibold text-primary-900 dark:text-primary-100 leading-relaxed bg-white dark:bg-gray-900 p-3 rounded-xl shadow-sm inline-block">
            Kesimpulan: Peningkatan jumlah klaster setelah empat klaster hanya menghasilkan variasi klaster yang relatif kecil. Karena itu, jumlah <strong>k = 4</strong> adalah kandidat terbaik untuk digunakan dalam proses pengelompokan menggunakan algoritma K-Means.
        </p>
    </div>

    <!-- Tabel Elbow -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Jumlah Klaster (k)</th>
                        <th class="py-3 px-4 font-semibold text-sm text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">Nilai WCSS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($elbowData as $data)
                    <tr class="{{ isset($data['optimal']) && $data['optimal'] ? 'bg-primary-50 dark:bg-primary-900/10' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50' }} transition-colors">
                        <td class="py-3 px-4 text-sm font-medium {{ isset($data['optimal']) && $data['optimal'] ? 'text-primary-600 dark:text-primary-400' : 'text-gray-900 dark:text-gray-100' }}">
                            {{ $data['k'] }}
                            @if(isset($data['optimal']) && $data['optimal'])
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                    Optimal
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $data['wcss'] }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Grafik Elbow Method -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Visualisasi Grafik Elbow Method</h3>
            <p class="text-sm text-gray-500 mt-1">Titik patahan (elbow) menunjukkan jumlah klaster optimal.</p>
        </div>
        <div class="p-6 flex justify-center bg-gray-50 dark:bg-gray-900/50">
            <img src="{{ asset('images/grafik_elbow_method.png') }}" alt="Grafik Elbow Method" class="max-w-full rounded-lg shadow-sm border border-gray-200 dark:border-gray-700" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-center text-gray-500 p-10 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl\'>Gambar tidak ditemukan. Pastikan ada file <code>public/images/grafik_elbow_method.png</code>.</div>'">
        </div>
    </div>

</div>
@endsection
