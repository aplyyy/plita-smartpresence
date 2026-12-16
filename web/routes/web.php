<?php

use App\Http\Controllers\{LoginController, WebhookController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'masuk'])->middleware('throttle:login');
Route::post('/keluar', [LoginController::class, 'keluar'])->middleware('auth');

Route::post('/webhook/whatsapp/{kunci}', WebhookController::class);
