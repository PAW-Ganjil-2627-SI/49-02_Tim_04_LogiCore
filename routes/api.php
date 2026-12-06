<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VendorController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // semua role boleh lihat
        Route::apiResource('vendors', VendorController::class)->only(['index', 'show']);

        // admin saja
        Route::middleware('role:admin')->group(function () {
            Route::apiResource('vendors', VendorController::class)->except(['index', 'show']);
        });
    });

});