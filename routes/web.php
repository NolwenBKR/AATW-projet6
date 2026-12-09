<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\ScanHistoryController;
use App\Http\Controllers\ExportController;

Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats/by-period', [StatsController::class, 'byPeriod']);
    Route::get('/stats/by-zone',   [StatsController::class, 'byZone']);
    Route::get('/stats/summary',   [StatsController::class, 'summary']);
    Route::get('/scans',           [ScanHistoryController::class, 'index']);
    Route::get('/scans/export',    [ExportController::class, 'export']);
});
