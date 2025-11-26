<?php

use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan struk contoh
Route::get('/struk', [StrukController::class, 'show'])->name('struk.show');

// Route untuk menampilkan struk berdasarkan ID transaksi
Route::get('/struk/{id}', [StrukController::class, 'showTransaction'])->name('struk.transaction');

// Route untuk generate struk dari form
Route::post('/struk/generate', [StrukController::class, 'generate'])->name('struk.generate');