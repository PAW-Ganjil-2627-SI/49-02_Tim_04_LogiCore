<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ZonasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('vendors.index'));

Route::get('/public/vendors', function () {
    return \App\Models\Vendor::all();
    });

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin,customer,petugas')->group(function () {
        Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
        Route::get('/zonasi', [ZonasiController::class, 'index'])->name('zonasi.index');
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('armada', ArmadaController::class)->only(['create', 'store', 'edit', 'update']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('vendors', VendorController::class)->except(['index', 'show']);
        Route::resource('barang', BarangController::class)->except(['index', 'show']);
        Route::resource('zonasi', ZonasiController::class)->except(['index', 'show']);
        Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])->name('armada.destroy');
    });
});
