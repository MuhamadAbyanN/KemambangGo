<?php

// FITUR 5: AKUN PENGUNJUNG (masuk, daftar, keluar, dan halaman Akun Saya)

use App\Http\Controllers\AkunController;
use Illuminate\Support\Facades\Route;

Route::controller(AkunController::class)->name('akun.')->group(function () {
    Route::get('/masuk', 'masuk')->name('masuk');
    Route::post('/masuk', 'prosesMasuk')->middleware('throttle:akun')->name('masuk.store');
    Route::get('/daftar', 'daftar')->name('daftar');
    Route::post('/daftar', 'prosesDaftar')->middleware('throttle:akun')->name('daftar.store');

    Route::middleware('auth')->group(function () {
        Route::post('/keluar', 'keluar')->name('keluar');
        Route::get('/akun', 'saya')->middleware('role:customer')->name('saya');
    });
});
