<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\AsetApiController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthApiController::class, 'login']);

    Route::get('/asets', [AsetApiController::class, 'index']);
    Route::get('/asets/{aset}', [AsetApiController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);

        Route::post('/asets', [AsetApiController::class, 'store']);
        Route::put('/asets/{aset}', [AsetApiController::class, 'update']);
        Route::delete('/asets/{aset}', [AsetApiController::class, 'destroy']);

        Route::post('/asets/{aset}/cek-peminjaman', [AsetApiController::class, 'cekPeminjaman']);
    });
});
