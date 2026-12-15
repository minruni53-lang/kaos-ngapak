
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Admin\ProductController;

// Halaman utama
Route::get('/', [CatalogController::class, 'index'])->name('home');

// Katalog dan detail produk
Route::get('/produk', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Admin: kelola produk
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
});
