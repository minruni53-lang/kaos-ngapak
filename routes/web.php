<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\SessionCheckoutController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\LoginController;

// Publik: katalog dan detail produk
Route::get('/produk', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/produk/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');

// Session checkout dan pesanan pelanggan
Route::middleware('auth')->group(function () {

    // Session produk
    Route::get('/session-produk', [SessionCheckoutController::class, 'index'])
        ->name('checkout.session');

    Route::post('/produk/{id}/pilih', [SessionCheckoutController::class, 'tambah'])
        ->name('checkout.tambah');

    Route::patch('/checkout/{id}/jumlah', [SessionCheckoutController::class, 'ubahJumlah'])
        ->name('checkout.jumlah');

    Route::delete('/checkout/{id}', [SessionCheckoutController::class, 'hapus'])
        ->name('checkout.hapus');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // Daftar pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    // Detail pesanan
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])
        ->name('pesanan.detail');
});

// Admin: CRUD produk
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class)
        ->except(['show']);
});
// Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');