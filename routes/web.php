<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;

// Route::view('/', 'welcome')->name('home');

Route::get('/', [LandingController::class, 'index'])->name('landingpage');
Route::get('/katalog-lengkap', [LandingController::class, 'katalogLengkap'])->name('katalog.lengkap');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
