<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Staff\AuthController;
use App\Http\Controllers\Api\Staff\OrderController;

Route::prefix('staff')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders/{order}/accept', [OrderController::class, 'accept']);
        Route::post('/orders/{order}/complete', [OrderController::class, 'complete']);
    });
});