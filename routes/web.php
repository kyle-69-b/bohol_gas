<?php
// routes/web.php

use App\Http\Controllers\ObserverController;
use App\Http\Controllers\PriceReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Stations
Route::get('/stations', [StationController::class, 'index'])->name('stations.index');
Route::get('/stations/{id}', [StationController::class, 'show'])->name('stations.show');
Route::get('/stations/{id}/qr', [StationController::class, 'downloadQr'])->name('stations.qr')->middleware('auth');

// Price Map
Route::get('/prices/map', [PriceReportController::class, 'map'])->name('prices.map');

// Report submission (authenticated only)
Route::middleware(['auth'])->group(function () {
    Route::get('/report/create', [PriceReportController::class, 'create'])->name('report.create');
    Route::post('/report/store', [PriceReportController::class, 'store'])->name('report.store');
});

// Observer routes
Route::middleware(['auth'])->prefix('observer')->group(function () {
    Route::get('/pending', [ObserverController::class, 'pendingReports'])
        ->name('observer.pending')
        ->middleware('can:verify price report');
    Route::post('/approve/{id}', [ObserverController::class, 'approve'])
        ->name('observer.approve')
        ->middleware('can:verify price report');
    Route::post('/reject/{id}', [ObserverController::class, 'reject'])
        ->name('observer.reject')
        ->middleware('can:verify price report');

    // Catch accidental GET requests and redirect back
    Route::get('/approve/{id}', fn() => redirect()->route('observer.pending'));
    Route::get('/reject/{id}',  fn() => redirect()->route('observer.pending'));
});

// Report PDF
Route::get('/reports/pdf', [ReportController::class, 'generatePriceReport'])->name('reports.pdf');

// Unsubscribe
Route::get('/unsubscribe/{id}', function($id) {
    return view('unsubscribe', ['userId' => $id]);
})->name('unsubscribe');

// Auth Routes
require __DIR__.'/auth.php';
