<?php

use App\Http\Controllers\Api\{AuthController, KehadiranController, ScanController, SiswaController};
use App\Http\Middleware\CekPeran;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [AuthController::class, 'profil']);

    Route::middleware(CekPeran::class . ':guru')->group(function () {
        Route::post('/scan', [ScanController::class, 'simpan'])->middleware('throttle:120,1');
        Route::get('/kehadiran/hari-ini', [KehadiranController::class, 'hariIni']);
        Route::put('/kehadiran/{siswa}', [KehadiranController::class, 'ubah']);
    });

    Route::middleware(CekPeran::class . ':siswa')->prefix('siswa')->group(function () {
        Route::get('/qr', [SiswaController::class, 'qr']);
        Route::get('/riwayat', [SiswaController::class, 'riwayat']);
    });
});
