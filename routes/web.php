<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\Admin\PeralatanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\BuatPenyewaanController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Middleware\AdminOnly;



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

// Login admin (halaman sendiri)
Route::get('/admin/masuk', [AdminLoginController::class, 'form'])->name('admin.login');
Route::post('/admin/masuk', [AdminLoginController::class, 'proses'])->name('admin.login.proses');

// Khusus admin
Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan');
    Route::get('/penyewaan/ekspor', [PenyewaanController::class, 'ekspor'])->name('penyewaan.ekspor');
    Route::get('/penyewaan/buat', [BuatPenyewaanController::class, 'form'])->name('penyewaan.buat');
    Route::post('/penyewaan/buat', [BuatPenyewaanController::class, 'simpan'])->name('penyewaan.simpan');
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan');
    Route::get('/peralatan/ekspor', [PeralatanController::class, 'ekspor'])->name('peralatan.ekspor');
    Route::get('/peralatan/tambah', [PeralatanController::class, 'create'])->name('peralatan.tambah');
    Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.simpan');
    Route::patch('/peralatan/{item}', [PeralatanController::class, 'update'])->name('peralatan.update');
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian');
    Route::get('/pengembalian/ekspor', [PengembalianController::class, 'ekspor'])->name('pengembalian.ekspor');
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');
    Route::post('/pelanggan', [PelangganController::class, 'simpan'])->name('pelanggan.simpan');
    Route::get('/pelanggan/ekspor', [PelangganController::class, 'ekspor'])->name('pelanggan.ekspor');
    Route::patch('/pelanggan/{user}/verifikasi', [PelangganController::class, 'verifikasi'])->name('pelanggan.verifikasi');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran', [PembayaranController::class, 'simpan'])->name('pembayaran.simpan');
    Route::get('/pembayaran/ekspor', [PembayaranController::class, 'ekspor'])->name('pembayaran.ekspor');
    Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::get('/pembayaran/kuitansi/{booking}', [PembayaranController::class, 'kuitansi'])->name('pembayaran.kuitansi');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/ekspor', [LaporanController::class, 'ekspor'])->name('laporan.ekspor');
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
    Route::put('/pengaturan/sandi', [PengaturanController::class, 'sandi'])->name('pengaturan.sandi');
    Route::patch('/pesanan/{booking}/status', [DashboardController::class, 'ubahStatus'])->name('pesanan.status');
});