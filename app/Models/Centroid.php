<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Centroid extends Model
{
    protected $fillable = [
        'research_config_id', 'iteration', 'cluster_label', 'coordinates', 'is_final'
    ];

    protected $casts = [
        'coordinates' => 'array'
    ];

    public function researchConfig()
    {
        return $this->belongsTo(ResearchConfig::class);
    }
}
