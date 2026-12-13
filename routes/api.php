<?php

use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // MODUL MASTER KAMAR
    Route::apiResource('kamar', \App\Http\Controllers\Api\KamarController::class);

    // MODULDATA PENGHUNI
    Route::apiResource('penghuni', \App\Http\Controllers\Api\PenghuniController::class);

    // MODUL STAFF
    Route::apiResource('staff', \App\Http\Controllers\Api\StaffController::class);

    // MODUL INVENTARIS ASET
    Route::apiResource('inventaris', \App\Http\Controllers\Api\InventarisController::class)->parameters(['inventaris' => 'inventaris']);
});