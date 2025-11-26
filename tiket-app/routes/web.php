<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;

Route::get('/', [TiketController::class, 'index']);
Route::get('/info', [TiketController::class, 'info']);
Route::post('/rekap', [TiketController::class, 'rekap'])->name('newtiket.rekap');
