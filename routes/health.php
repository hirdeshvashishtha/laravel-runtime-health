<?php
use Illuminate\Support\Facades\Route;
use RuntimeHealth\HealthController;

Route::prefix(config('runtime-health.prefix', 'health'))->group(function () {
    Route::get('/live', [HealthController::class, 'live']);
    Route::get('/ready', [HealthController::class, 'ready']);
});
