<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AlertController as AdminAlertController;
use App\Http\Controllers\Admin\MeasurementController;
use App\Http\Controllers\Admin\PollutantController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\ThresholdController;
use App\Http\Controllers\Admin\WeatherController;
use App\Http\Controllers\Admin\ZoneController;
use App\Http\Controllers\Api\LatestDataController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Monitoring\ChartSeriesController;
use App\Http\Controllers\Monitoring\DashboardController;
use App\Http\Controllers\Monitoring\LiveStateController;
use App\Http\Controllers\Monitoring\MapController;
use App\Http\Controllers\Monitoring\MapDataController;
use App\Http\Controllers\Monitoring\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsResponsible;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/map', MapController::class)->name('map.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/monitoring/chart-series', ChartSeriesController::class)->name('monitoring.chart');
    Route::get('/monitoring/map-data', MapDataController::class)->name('monitoring.map-data');
    Route::get('/monitoring/live-state', LiveStateController::class)->name('monitoring.live-state');

    Route::prefix('api')->group(function () {
        Route::get('/latest-data', LatestDataController::class)->name('api.latest-data');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', EnsureUserIsResponsible::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::resource('zones', ZoneController::class)->except(['show']);
        Route::resource('stations', StationController::class)->except(['show']);
        Route::resource('pollutants', PollutantController::class)->except(['show']);
        Route::resource('thresholds', ThresholdController::class)->except(['show']);
        Route::resource('measurements', MeasurementController::class)->only(['index', 'store']);
        Route::resource('weather', WeatherController::class)->only(['index', 'store']);
        Route::resource('alerts', AdminAlertController::class)->only(['index', 'update']);
    });

require __DIR__.'/auth.php';
