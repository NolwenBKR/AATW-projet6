<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\QrImageController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\ScanHistoryController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/q/{code_court}', [ScanController::class, 'redirect'])
    ->where('code_court', '[A-Za-z0-9_-]{1,20}')
    ->name('qr.redirect');

Route::get('/qr/{code_court}/{format}', [QrImageController::class, 'telecharger'])
    ->where('format', 'png|svg|pdf');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats/by-period', [StatsController::class, 'byPeriod']);
    Route::get('/stats/by-zone',   [StatsController::class, 'byZone']);
    Route::get('/stats/summary',   [StatsController::class, 'summary']);
    Route::get('/scans',           [ScanHistoryController::class, 'index']);
    Route::get('/scans/export',    [ExportController::class, 'export']);
    // Utilisée par la fenêtre « Ajuster le quota » du tableau de bord
    Route::patch('/qr-codes/{qr}/quota', [QrCodeController::class, 'updateQuota'])->name('dashboard.quota');
});

// Création et gestion des QR codes (utilisateur connecté)
Route::middleware('auth')->prefix('codes')->name('codes.')->group(function () {
    Route::get('/', [QrCodeController::class, 'index'])->name('index');
    Route::get('/nouveau', [QrCodeController::class, 'create'])->name('create');
    Route::post('/', [QrCodeController::class, 'store'])->name('store');
    Route::patch('/{qr}/quota', [QrCodeController::class, 'updateQuota'])->name('quota');
    Route::patch('/{qr}/pause', [QrCodeController::class, 'togglePause'])->name('pause');
    Route::delete('/{qr}', [QrCodeController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';