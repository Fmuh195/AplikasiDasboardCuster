<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IterationLog extends Model
{
    protected $fillable = [
        'research_config_id', 'iteration', 'sse', 'centroid_changes', 'n_reassigned'
    ];

    protected $casts = [
        'centroid_changes' => 'array'
    ];

    public function researchConfig()
    {
        return $this->belongsTo(ResearchConfig::class);
    }
}
