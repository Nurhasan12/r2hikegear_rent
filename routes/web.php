<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PenyewaController;

// Route::view('/', 'welcome')->name('home');

Route::get('/', [LandingController::class, 'index'])->name('landingpage');
Route::get('/katalog-lengkap', [LandingController::class, 'katalogLengkap'])->name('katalog.lengkap');
Route::get('/form-pesan', [LandingController::class, 'formPesan'])->name('form.pesan');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('admin/dashboard', 'pages.admin.index')->name('dashboard');
    Route::view('admin/katalog', 'pages.admin.katalog.index')->name('admin.katalog');
    Route::view('admin/request', 'pages.admin.request.index')->name('admin.request');
    Route::get('admin/penyewa', [App\Http\Controllers\PenyewaController::class, 'index'])->name('admin.penyewa');
    Route::redirect('dashboard', 'admin/dashboard');
});

require __DIR__.'/settings.php';
