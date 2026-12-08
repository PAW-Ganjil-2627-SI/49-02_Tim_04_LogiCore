<?php

use App\Http\Controllers\Api\ApiArmadaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\ZonasiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('vendors', VendorController::class)->only(['index', 'show']);
        Route::apiResource('barang', BarangController::class)->only(['index', 'show']);
        Route::apiResource('armada', ApiArmadaController::class)->only(['index', 'show']);
        Route::apiResource('zonasi', ZonasiController::class)->only(['index', 'show']);

        Route::middleware('role:admin')->group(function () {
        Route::apiResource('vendors', VendorController::class)->except(['index', 'show']);
        Route::apiResource('barang', BarangController::class)->except(['index', 'show']);
        Route::apiResource('armada', ApiArmadaController::class)->except(['index', 'show']);
        Route::apiResource('zonasi', ZonasiController::class)->except(['index', 'show']);
        });
    });
});