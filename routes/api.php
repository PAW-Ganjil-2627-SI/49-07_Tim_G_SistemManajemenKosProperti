<?php

use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // ===== Laila - Master Kamar =====
    Route::apiResource('kamar', \App\Http\Controllers\Api\KamarController::class);

    // ===== Nadiya - Data Penghuni =====
    Route::apiResource('penghuni', \App\Http\Controllers\Api\PenghuniController::class);

    // ===== Greenaura - Staff =====
    Route::apiResource('staff', \App\Http\Controllers\Api\StaffController::class);

    // ===== Evania - Inventaris Aset =====
    Route::apiResource('inventaris', \App\Http\Controllers\Api\InventarisController::class)
        ->parameters(['inventaris' => 'inventaris']);
});