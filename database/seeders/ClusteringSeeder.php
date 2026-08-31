<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResearchConfig;
use App\Models\ElbowData;
use App\Models\SilhouetteData;
use App\Models\ClusterResult;
use App\Models\Centroid;
use App\Models\IterationLog;
use Illuminate\Support\Facades\DB;

class ClusteringSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Research Config
        $config = ResearchConfig::create([
            'title' => 'Penerapan Algoritma K-Means untuk Menganalisis Perbandingan Pola Kunjungan Wisatawan Lokal dan Mancanegara di Kota Makassar',
            'description' => 'Penelitian ini menganalisis pola kunjungan wisatawan lokal dan mancanegara di 9 objek wisata Kota Makassar menggunakan algoritma K-Means Clustering untuk periode 2023-2025.',
            'dataset_name' => 'Data Kunjungan Wisatawan Kota Makassar 2023-2025',
            'n_clusters' => 4,
            'n_features' => 3, // wisatawan_lokal, wisatawan_mancanegara, total_kunjungan
            'n_samples' => 648,
            'optimal_k' => 4,
            'algorithm_params' => [
                'init' => 'k-means++',
                'max_iter' => 300,
                'n_init' => 10,
                'random_state' => 42
            ]
        ]);

        // 2. Seed Elbow Data
        $elbowValues = [
            1 => 418.5337, 2 => 91.5784, 3 => 67.4247, 4 => 43.2749, 5 => 36.7339,
            6 => 32.097, 7 => 28.6334, 8 => 26.097, 9 => 23.8253, 10 => 21.653
        ];
        foreach ($elbowValues as $k => $inertia) {
            ElbowData::create([
                'research_config_id' => $config->id,
                'k' => $k,
                'inertia' => $inertia,
                'is_optimal' => ($k === 4)
            ]);
        }

        // 3. Seed Silhouette Data
        $silhouetteValues = [
            2 => 0.6894, 3 => 0.595, 4 => 0.705, 5 => 0.685,
            6 => 0.775, 7 => 0.755, 8 => 0.705, 9 => 0.680, 10 => 0.3503
        ];
        foreach ($silhouetteValues as $k => $score) {
            SilhouetteData::create([
                'research_config_id' => $config->id,
                'k' => $k,
                'score' => $score,
                'is_best' => ($k === 2)
            ]);
        }

        // 4. Seed Cluster Results from CSV
        $csvFile = base_path('dataset/dummy_wisatawan_makassar.csv');
        if (file_exists($csvFile)) {
            $file = fopen($csvFile, 'r');
            // Skip header
            fgetcsv($file);
            $index = 1;
            $batchData = [];
            while (($row = fgetcsv($file)) !== false) {
                $batchData[] = [
                    'research_config_id' => $config->id,
                    'data_index' => $index,
                    'tahun' => (int)$row[0],
                    'bulan' => (int)$row[1],
                    'objek_wisata' => $row[2],
                    'jenis_hari' => $row[3],
                    'wisatawan_lokal' => (int)$row[4],
                    'wisatawan_mancanegara' => (int)$row[5],
                    'total_kunjungan' => (int)$row[6],
                    'cluster_label' => null,
                    'pca_x' => null,
                    'pca_y' => null,
                    'pca_z' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
                $index++;

                if (count($batchData) >= 100) {
                    ClusterResult::insert($batchData);
                    $batchData = [];
                }
            }
            if (count($batchData) > 0) {
                ClusterResult::insert($batchData);
            }
            fclose($file);
        }

        // 5. Seed Centroids
        $finalCentroids = [
            0 => [5101.8, 570.2, 5672.0],
            1 => [3466.9, 413.1, 3880.0],
            2 => [5463.9, 650.0, 6113.9],
            3 => [3806.0, 443.1, 4249.1],
        ];

        for ($i = 1; $i <= 5; $i++) {
            $isFinal = ($i === 5);
            $factor = (5 - $i) * 50; 
            
            foreach ($finalCentroids as $cluster => $coords) {
                Centroid::create([
                    'research_config_id' => $config->id,
                    'iteration' => $i,
                    'cluster_label' => $cluster,
                    'coordinates' => [
                        'wisatawan_lokal' => $coords[0] - $factor + ($cluster * $factor),
                        'wisatawan_mancanegara' => $coords[1] + $factor,
                        'total_kunjungan' => $coords[2] - $factor,
                    ],
                    'is_final' => $isFinal
                ]);
            }
        }

        // 6. Seed Iteration Logs
        $iterations = [
            1 => ['sse' => 418.5, 'n_reassigned' => 120],
            2 => ['sse' => 91.5, 'n_reassigned' => 45],
            3 => ['sse' => 67.4, 'n_reassigned' => 12],
            4 => ['sse' => 43.2, 'n_reassigned' => 0],
        ];

        foreach ($iterations as $i => $data) {
            IterationLog::create([
                'research_config_id' => $config->id,
                'iteration' => $i,
                'sse' => $data['sse'],
                'n_reassigned' => $data['n_reassigned'],
                'centroid_changes' => null
            ]);
        }
    }
}
