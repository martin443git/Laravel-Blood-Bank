<?php

use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BloodBagController;
use App\Http\Controllers\Api\BloodBankController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\RefrigeratorController;
use App\Http\Controllers\Api\TemperatureLogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/blood-bags/expiring-soon', [BloodBagController::class, 'expiringSoon']);
    Route::get('/blood-bags/expired', [BloodBagController::class, 'expired']);
    Route::get('/blood-bags/near-risk-percentage', [BloodBagController::class, 'nearRiskPercentage']);

    Route::get('/refrigerators/{refrigerator}/risk-analysis', [RefrigeratorController::class, 'riskAnalysis']);

    Route::apiResource('blood-banks', BloodBankController::class);
    Route::apiResource('refrigerators', RefrigeratorController::class);
    Route::apiResource('blood-bags', BloodBagController::class);
    Route::apiResource('temperature-logs', TemperatureLogController::class);
    Route::get('/alerts', [AlertController::class, 'index']);
    Route::post('/alerts/{refrigerator}', [AlertController::class, 'store']);
    Route::get('/me', fn (Request $request) => $request->user());
});
