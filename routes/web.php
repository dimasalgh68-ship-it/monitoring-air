<?php

use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\MonitoringController2;
use Illuminate\Support\Facades\Route;

// Route utama - Monitoring kualitas air
Route::get('/', [MonitoringController2::class, 'index'])->name('monitoring.index');
Route::get('/monitoring/data', [MonitoringController2::class, 'getData'])->name('monitoring.data');
Route::get('/monitoring/logs', [MonitoringController2::class, 'getLogs'])->name('monitoring.logs');

// Route welcome (jika masih diperlukan)
Route::get('/welcome', function () {
    return view('/welcome');
});

// // Route alternatif untuk monitoring lama (index)
// Route::get('/monitoring-old', [MonitoringController::class, 'index'])->name('monitoring.old');
// Route::get('/monitoring-old/send', [MonitoringController::class, 'sendSensor']);
// Route::get('/monitoring-old/data', [MonitoringController::class, 'getData']);
// Route::get('/monitoring-old/logs', [MonitoringController::class, 'getLogs']);
