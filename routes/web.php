<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ATURAN FILE INI (baca dulu!)
|--------------------------------------------------------------------------
| - Bagian AUTH punya bersama: jangan diubah.
| - Tiap orang HANYA menulis di dalam blok modulnya sendiri.
| - Tulis nama controller lengkap (\App\Http\Controllers\NamaController::class),
|   JANGAN menambah baris "use" di atas -> biar tidak bentrok (conflict).
| - Hapus data = khusus admin -> pakai ->middleware('role:admin').
*/

// ===== AUTH (bersama - jangan diubah) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== SEMUA HALAMAN MODUL (wajib login) =====
Route::middleware('auth')->group(function () {

    // Halaman awal setelah login
    Route::redirect('/', '/kamar')->name('beranda');

    // ===== MODUL MASTER KAMAR (Laila) =====
    Route::resource('kamar', \App\Http\Controllers\KamarController::class)->except(['destroy']);
    Route::delete('kamar/{kamar}', [\App\Http\Controllers\KamarController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('kamar.destroy');
    // ===== AKHIR MODUL MASTER KAMAR =====

    // ===== MODUL DATA PENGHUNI (Nadiya) =====
    Route::resource('penghuni', \App\Http\Controllers\PenghuniController::class)
        ->except(['destroy']);
    Route::delete('penghuni/{penghuni}', [\App\Http\Controllers\PenghuniController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('penghuni.destroy');
    // ===== AKHIR MODUL DATA PENGHUNI =====

    // ===== MODUL STAFF / HOUSEKEEPER (Greenaura) =====
    Route::view('/staff/jadwal', 'staff.jadwal')->name('staff.jadwal');
    Route::resource('staff', \App\Http\Controllers\StaffController::class)->only(['index', 'store', 'edit', 'update'])->parameters(['staff' => 'staff']);
    Route::delete('/staff/{staff}', [\App\Http\Controllers\StaffController::class, 'destroy'])->middleware('role:admin')->name('staff.destroy');
    // ===== AKHIR MODUL STAFF =====

    // ===== MODUL INVENTARIS ASET (Evania) =====
    Route::resource('inventaris', \App\Http\Controllers\InventarisController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['destroy']);
    Route::delete('inventaris/{inventaris}', [\App\Http\Controllers\InventarisController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('inventaris.destroy');
    // ===== AKHIR MODUL INVENTARIS ASET =====

    Route::get('/api/data-staff', function () {
        return \App\Models\Staff::all();
    });

});
