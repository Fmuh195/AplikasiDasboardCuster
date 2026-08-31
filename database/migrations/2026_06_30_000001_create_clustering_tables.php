<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_configs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('dataset_name');
            $table->integer('n_clusters');
            $table->integer('n_features');
            $table->integer('n_samples');
            $table->integer('optimal_k');
            $table->json('algorithm_params')->nullable();
            $table->timestamps();
        });

        Schema::create('elbow_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_config_id')->constrained()->cascadeOnDelete();
            $table->integer('k');
            $table->double('inertia');
            $table->boolean('is_optimal')->default(false);
            $table->timestamps();
        });

        Schema::create('silhouette_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_config_id')->constrained()->cascadeOnDelete();
            $table->integer('k');
            $table->double('score');
            $table->boolean('is_best')->default(false);
            $table->timestamps();
        });

        Schema::create('cluster_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_config_id')->constrained()->cascadeOnDelete();
            $table->integer('data_index');
            $table->string('objek_wisata');
            $table->integer('tahun');
            $table->integer('bulan')->nullable();
            $table->string('jenis_hari');
            $table->integer('wisatawan_lokal');
            $table->integer('wisatawan_mancanegara');
            $table->integer('total_kunjungan');
            $table->integer('cluster_label')->nullable();
            $table->double('pca_x')->nullable();
            $table->double('pca_y')->nullable();
            $table->double('pca_z')->nullable();
            $table->timestamps();
        });

        Schema::create('centroids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_config_id')->constrained()->cascadeOnDelete();
            $table->integer('iteration');
            $table->integer('cluster_label');
            $table->json('coordinates');
            $table->boolean('is_final')->default(false);
            $table->timestamps();
        });

        Schema::create('iteration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_config_id')->constrained()->cascadeOnDelete();
            $table->integer('iteration');
            $table->double('sse');
            $table->json('centroid_changes')->nullable();
            $table->integer('n_reassigned')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iteration_logs');
        Schema::dropIfExists('centroids');
        Schema::dropIfExists('cluster_results');
        Schema::dropIfExists('silhouette_data');
        Schema::dropIfExists('elbow_data');
        Schema::dropIfExists('research_configs');
    }
};
