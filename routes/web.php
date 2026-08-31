<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/elbow-method', [DashboardController::class, 'elbowMethod'])->name('elbow-method');
Route::get('/silhouette-score', [DashboardController::class, 'silhouetteScore'])->name('silhouette-score');
Route::get('/kmeans-process', [DashboardController::class, 'kmeansProcess'])->name('kmeans-process');
Route::get('/cluster-results', [DashboardController::class, 'clusterResults'])->name('cluster-results');
Route::get('/dataset', [DashboardController::class, 'dataset'])->name('dataset');
Route::get('/dataset/download', [DashboardController::class, 'downloadDataset'])->name('dataset.download');
