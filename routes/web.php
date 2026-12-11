<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PemesananController;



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

    Route::post('/pesan', [PemesananController::class, 'store'])->name('pesan.simpan');
    Route::get('/pesanan', [PemesananController::class, 'index'])->name('pesanan');
    Route::get('/pesanan/{booking}', [PemesananController::class, 'show'])->name('pesanan.detail');
    Route::patch('/pesanan/{booking}/batal', [PemesananController::class, 'batal'])->name('pesanan.batal');

});

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/alat/{item}', [KatalogController::class, 'show'])->name('alat.detail');

// Keranjang (publik, disimpan di session)
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
Route::post('/keranjang/tambah/{item}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{item}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{item}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');