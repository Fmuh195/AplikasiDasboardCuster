<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchConfig extends Model
{
    protected $fillable = [
        'title', 'description', 'dataset_name', 'n_clusters',
        'n_features', 'n_samples', 'optimal_k', 'algorithm_params'
    ];

    protected $casts = [
        'algorithm_params' => 'array'
    ];

    public function elbowData()
    {
        return $this->hasMany(ElbowData::class);
    }

    public function silhouetteData()
    {
        return $this->hasMany(SilhouetteData::class);
    }

    public function clusterResults()
    {
        return $this->hasMany(ClusterResult::class);
    }

    public function centroids()
    {
        return $this->hasMany(Centroid::class);
    }

    public function iterationLogs()
    {
        return $this->hasMany(IterationLog::class);
    }
}
