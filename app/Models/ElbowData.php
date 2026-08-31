<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElbowData extends Model
{
    protected $fillable = [
        'research_config_id', 'k', 'inertia', 'is_optimal'
    ];

    public function researchConfig()
    {
        return $this->belongsTo(ResearchConfig::class);
    }
}
