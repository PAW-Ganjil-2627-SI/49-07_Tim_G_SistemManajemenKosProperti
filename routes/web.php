<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Wajib login
Route::middleware('auth')->group(function () {

    // Halaman awal setelah login
    Route::redirect('/', '/kamar')->name('beranda');

    // MODUL MASTER KAMAR (Laila)
    Route::resource('kamar', \App\Http\Controllers\KamarController::class)->except(['destroy']);
    Route::delete('kamar/{kamar}', [\App\Http\Controllers\KamarController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('kamar.destroy');

    // MODUL DATA PENGHUNI (Nadiya)
    Route::resource('penghuni', \App\Http\Controllers\PenghuniController::class)
        ->except(['destroy']);
    Route::delete('penghuni/{penghuni}', [\App\Http\Controllers\PenghuniController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('penghuni.destroy');

    // MODUL STAFF / HOUSEKEEPER (Greenaura)
    Route::view('/staff/jadwal', 'staff.jadwal')->name('staff.jadwal');
    Route::resource('staff', \App\Http\Controllers\StaffController::class)->only(['index', 'store', 'edit', 'update'])->parameters(['staff' => 'staff']);
    Route::delete('/staff/{staff}', [\App\Http\Controllers\StaffController::class, 'destroy'])->middleware('role:admin')->name('staff.destroy');

    // MODUL INVENTARIS ASET (Evania)
    Route::resource('inventaris', \App\Http\Controllers\InventarisController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['destroy']);
    Route::delete('inventaris/{inventaris}', [\App\Http\Controllers\InventarisController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('inventaris.destroy');
    });

// Endpoint API untuk praktikum deployment
