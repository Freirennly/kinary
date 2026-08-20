<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{umkm:slug}', [UmkmController::class, 'show'])->name('umkm.show');

Route::get('/produk', [ProductController::class, 'index'])->name('product.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/peta/cetak', [UmkmController::class, 'printMap'])->name('peta.cetak');
Route::get('/peta', [UmkmController::class, 'map'])->name('peta.index');

Route::view('/tentang', 'pages.tentang')->name('tentang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('umkm', AdminUmkmController::class)->except(['show']);
    Route::delete('umkm/{umkm}/image/{image}', [AdminUmkmController::class, 'deleteImage'])->name('umkm.image.destroy');
    
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/import', [\App\Http\Controllers\Admin\ProductImportController::class, 'index'])->name('import.index');
        Route::get('/import/template', [\App\Http\Controllers\Admin\ProductImportController::class, 'downloadTemplate'])->name('import.template');
        Route::get('/import/umkm-reference', [\App\Http\Controllers\Admin\ProductImportController::class, 'downloadUmkmReference'])->name('import.umkm_reference');
        Route::post('/import/upload', [\App\Http\Controllers\Admin\ProductImportController::class, 'upload'])->name('import.upload');
        Route::get('/import/preview', [\App\Http\Controllers\Admin\ProductImportController::class, 'preview'])->name('import.preview');
        Route::post('/import/commit', [\App\Http\Controllers\Admin\ProductImportController::class, 'commit'])->name('import.commit');
        Route::post('/import/cancel', [\App\Http\Controllers\Admin\ProductImportController::class, 'cancel'])->name('import.cancel');
    });

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show'])->middleware('can:admin');
});
