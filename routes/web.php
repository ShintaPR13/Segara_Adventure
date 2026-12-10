<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;


// Halaman utama (boleh dibuka siapa saja)
Route::get('/', function () {
    return view('customer.dashboard_customer');
})->name('beranda');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/masuk', function () {
        return view('customer.login_customer');
    })->name('login');

    Route::post('/masuk', [AuthController::class, 'login'])->name('login.proses');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');