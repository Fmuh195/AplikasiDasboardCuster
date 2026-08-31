<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClusterResult extends Model
{
    protected $fillable = [
        'research_config_id', 'data_index', 'objek_wisata', 'tahun', 'bulan', 'jenis_hari',
        'wisatawan_lokal', 'wisatawan_mancanegara', 'total_kunjungan',
        'cluster_label', 'pca_x', 'pca_y', 'pca_z'
    ];

    public function researchConfig()
    {
        return $this->belongsTo(ResearchConfig::class);
    }
}
