<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClusterResult;

class DashboardController extends Controller
{
    public function index()
    {
        // 4 Clusters summary based on provided data
        $finalClusters = [
            [
                'cluster' => 0,
                'wisatawan_lokal' => 5101.8,
                'wisatawan_mancanegara' => 570.2,
                'jumlah_data' => 160,
                'jenis_hari_dominan' => 'Weekday',
                'bulan_dominan' => 'Jan, Feb, Mar',
                'objek_wisata_dominan' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark',
            ],
            [
                'cluster' => 1,
                'wisatawan_lokal' => 3466.9,
                'wisatawan_mancanegara' => 413.1,
                'jumlah_data' => 162,
                'jenis_hari_dominan' => 'Weekend',
                'bulan_dominan' => 'Jan, Feb, Mar',
                'objek_wisata_dominan' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark',
            ],
            [
                'cluster' => 2,
                'wisatawan_lokal' => 5463.9,
                'wisatawan_mancanegara' => 650,
                'jumlah_data' => 164,
                'jenis_hari_dominan' => 'Weekday',
                'bulan_dominan' => 'Jul, Agu, Sep',
                'objek_wisata_dominan' => 'Fort Rotterdam, Pantai Losari, Akkarena',
            ],
            [
                'cluster' => 3,
                'wisatawan_lokal' => 3806,
                'wisatawan_mancanegara' => 443.1,
                'jumlah_data' => 162,
                'jenis_hari_dominan' => 'Weekend',
                'bulan_dominan' => 'Jul, Agu, Sep',
                'objek_wisata_dominan' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark',
            ]
        ];

        return view('dashboard.index', compact('finalClusters'));
    }

    public function elbowMethod()
    {
        $elbowData = [
            ['k' => 1, 'wcss' => 418.5337],
            ['k' => 2, 'wcss' => 91.5784],
            ['k' => 3, 'wcss' => 67.4247],
            ['k' => 4, 'wcss' => 43.2749, 'optimal' => true],
            ['k' => 5, 'wcss' => 36.7339],
            ['k' => 6, 'wcss' => 32.097],
            ['k' => 7, 'wcss' => 28.6334],
            ['k' => 8, 'wcss' => 26.097],
            ['k' => 9, 'wcss' => 23.8253],
            ['k' => 10, 'wcss' => 21.653],
        ];
        return view('dashboard.elbow-method', compact('elbowData'));
    }

    public function silhouetteScore()
    {
        $silhouetteData = [
            ['k' => 2, 'score' => 0.6894, 'best' => true],
            ['k' => 3, 'score' => 0.5772],
            ['k' => 4, 'score' => 0.4597],
            ['k' => 5, 'score' => 0.4564],
            ['k' => 6, 'score' => 0.3998],
            ['k' => 7, 'score' => 0.3823],
            ['k' => 8, 'score' => 0.3625],
            ['k' => 9, 'score' => 0.3628],
            ['k' => 10, 'score' => 0.3503],
        ];
        return view('dashboard.silhouette-score', compact('silhouetteData'));
    }

    public function kmeansProcess()
    {
        $centroids = [
            [
                'cluster' => 'Cluster 1',
                'bulan' => '0.090909',
                'weekday' => '1',
                'weekend' => '0',
                'lokal' => '0.155579',
                'mancanegara' => '0.471391'
            ],
            [
                'cluster' => 'Cluster 2',
                'bulan' => '0.181818',
                'weekday' => '0',
                'weekend' => '1',
                'lokal' => '0.134172',
                'mancanegara' => '0.216549'
            ],
            [
                'cluster' => 'Cluster 3',
                'bulan' => '0.545455',
                'weekday' => '1',
                'weekend' => '0',
                'lokal' => '0.159465',
                'mancanegara' => '0.283891'
            ],
            [
                'cluster' => 'Cluster 4',
                'bulan' => '0.909091',
                'weekday' => '0',
                'weekend' => '1',
                'lokal' => '0.271637',
                'mancanegara' => '0.029489'
            ]
        ];
        return view('dashboard.kmeans-process', compact('centroids'));
    }

    public function dataset()
    {
        // For simplicity and speed, just fetch dataset without heavy processing.
        // We paginate to prevent freezing if data is large.
        $dataset = ClusterResult::paginate(50);
        return view('dashboard.dataset', compact('dataset'));
    }

    public function downloadDataset()
    {
        $filePath = base_path('dataset/dummy_wisatawan_makassar.csv');
        if (file_exists($filePath)) {
            return response()->download($filePath, 'dataset_wisatawan_makassar.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }
        return redirect()->back()->with('error', 'Dataset file not found.');
    }

    public function clusterResults()
    {
        $clusters = [
            [
                'cluster' => 0,
                'lokal' => 5101.8,
                'mancanegara' => 570.2,
                'jumlah_data' => 160,
                'jenis_hari' => 'Weekday',
                'bulan' => 'Jan, Feb, Mar',
                'objek_wisata' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark'
            ],
            [
                'cluster' => 1,
                'lokal' => 3466.9,
                'mancanegara' => 413.1,
                'jumlah_data' => 162,
                'jenis_hari' => 'Weekend',
                'bulan' => 'Jan, Feb, Mar',
                'objek_wisata' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark'
            ],
            [
                'cluster' => 2,
                'lokal' => 5463.9,
                'mancanegara' => 650,
                'jumlah_data' => 164,
                'jenis_hari' => 'Weekday',
                'bulan' => 'Jul, Agu, Sep',
                'objek_wisata' => 'Fort Rotterdam, Pantai Losari, Akkarena'
            ],
            [
                'cluster' => 3,
                'lokal' => 3806,
                'mancanegara' => 443.1,
                'jumlah_data' => 162,
                'jenis_hari' => 'Weekend',
                'bulan' => 'Jul, Agu, Sep',
                'objek_wisata' => 'Akkarena, Benteng Somba Opu, Bugis Waterpark'
            ]
        ];
        
        return view('dashboard.cluster-results', compact('clusters'));
    }
}
