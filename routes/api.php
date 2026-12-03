<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KamarController;

Route::name('api.')->group(function () {
    Route::apiResource('kamar', KamarController::class);
});
