<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransaksiController;

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::prefix('admin')->middleware('admin')->group(function () {

Route::get('/', function () {
    return redirect()->route('produk.index');
});
Route::get('/produk', [ProductController::class, 'adminIndex'])->name('produk.index');
Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{product}', [ProductController::class, 'update'])->name('produk.update');
Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('produk.destroy');
Route::get('/pesanan', [PesananController::class, 'index'])->name('admin.pesanan.index');
Route::put('/pesanan/{id}', [PesananController::class, 'update'])->name('admin.pesanan.update');
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('admin.riwayat.index');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});
Route::get('/menu', [ProductController::class, 'index'])->name('menu.index');
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::post('/keranjang/kurangi/{id}', [KeranjangController::class, 'kurangi'])->name('keranjang.kurangi');
Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
Route::get('/menu/search', [ProductController::class, 'search'])->name('menu.search');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/pesan', [TransaksiController::class, 'store'])->name('pesan.store');

Route::get('/admin/laporan-harian', [App\Http\Controllers\RiwayatController::class, 'laporanHarian'])
    ->name('laporan.harian');
