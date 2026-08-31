<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SilhouetteData extends Model
{
    protected $fillable = [
        'research_config_id', 'k', 'score', 'is_best'
    ];

    public function researchConfig()
    {
        return $this->belongsTo(ResearchConfig::class);
    }
}
