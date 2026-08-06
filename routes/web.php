<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PenyewaController;

// Route::view('/', 'welcome')->name('home');

Route::get('/', [LandingController::class, 'index'])->name('landingpage');
Route::get('/katalog-lengkap', [LandingController::class, 'katalogLengkap'])->name('katalog.lengkap');
Route::get('/form-pesan', [LandingController::class, 'formPesan'])->name('form.pesan');
Route::post('/form-pesan', [LandingController::class, 'storeSewa'])->name('sewa.store');
Route::get('/check-product-stock', [LandingController::class, 'checkStock'])->name('products.check-stock');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('admin/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::post('admin/dashboard/holiday', [App\Http\Controllers\DashboardController::class, 'updateHoliday'])->name('admin.dashboard.holiday');

    // Catalog CRUD
    Route::get('admin/katalog', [App\Http\Controllers\KatalogController::class, 'index'])->name('admin.katalog');
    Route::post('admin/katalog', [App\Http\Controllers\KatalogController::class, 'store'])->name('admin.katalog.store');
    Route::put('admin/katalog/{katalog}', [App\Http\Controllers\KatalogController::class, 'update'])->name('admin.katalog.update');
    Route::delete('admin/katalog/{katalog}', [App\Http\Controllers\KatalogController::class, 'destroy'])->name('admin.katalog.destroy');

    // Product CRUD
    Route::post('admin/product', [App\Http\Controllers\ProductController::class, 'store'])->name('admin.product.store');
    Route::put('admin/product/{product}', [App\Http\Controllers\ProductController::class, 'update'])->name('admin.product.update');
    Route::delete('admin/product/{product}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('admin.product.destroy');

    // Booking actions
    Route::get('admin/request', [App\Http\Controllers\RequestController::class, 'index'])->name('admin.request');
    Route::post('admin/request/{sewa}/confirm', [App\Http\Controllers\RequestController::class, 'confirm'])->name('admin.request.confirm');
    Route::post('admin/request/{sewa}/reject', [App\Http\Controllers\RequestController::class, 'reject'])->name('admin.request.reject');

    Route::get('admin/penyewa', [App\Http\Controllers\PenyewaController::class, 'index'])->name('admin.penyewa');
    Route::post('admin/penyewa/{sewa}/activate', [App\Http\Controllers\PenyewaController::class, 'activateRental'])->name('admin.penyewa.activate');
    Route::post('admin/penyewa/{sewa}/return', [App\Http\Controllers\PenyewaController::class, 'returnRental'])->name('admin.penyewa.return');
    Route::post('admin/penyewa/{sewa}/finish-washing', [App\Http\Controllers\PenyewaController::class, 'finishWashing'])->name('admin.penyewa.finishWashing');
    Route::post('admin/penyewa/{sewa}/cancel', [App\Http\Controllers\PenyewaController::class, 'cancel'])->name('admin.penyewa.cancel');
    Route::put('admin/penyewa/{sewa}', [App\Http\Controllers\PenyewaController::class, 'update'])->name('admin.penyewa.update');

    // Keuangan (Pengeluaran & Pemasukan)
    Route::get('admin/keuangan', [App\Http\Controllers\KeuanganController::class, 'index'])->name('admin.keuangan');
    Route::post('admin/keuangan', [App\Http\Controllers\KeuanganController::class, 'store'])->name('admin.keuangan.store');
    Route::delete('admin/keuangan/{keuangan}', [App\Http\Controllers\KeuanganController::class, 'destroy'])->name('admin.keuangan.destroy');

    Route::redirect('dashboard', 'admin/dashboard');
});

require __DIR__ . '/settings.php';
