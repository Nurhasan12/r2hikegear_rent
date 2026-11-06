<?php

use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberImpersonationController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RentalControlController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\TestimonialController;
use App\Http\Middleware\RequireAdmin;
use App\Http\Middleware\RequireMember;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/testimoni/{sewa}', [TestimonialController::class, 'create'])->middleware(['signed', 'throttle:30,1'])->name('testimonials.create');
Route::post('/testimoni/{sewa}', [TestimonialController::class, 'store'])->middleware(['signed', 'throttle:10,1'])->name('testimonials.store');
Route::get('/lacak-pesanan', [LandingController::class, 'trackRental'])->middleware('throttle:30,1')->name('rental.track');
Route::redirect('/beranda', '/')->name('landingpage');
Route::get('/katalog-lengkap', [LandingController::class, 'katalogLengkap'])->name('katalog.lengkap');
Route::get('/produk/{product}', [LandingController::class, 'productDetail'])->name('product.detail');
Route::get('/form-pesan', [LandingController::class, 'formPesan'])->name('form.pesan');
Route::post('/form-pesan', [LandingController::class, 'storeSewa'])->name('sewa.store');
Route::post('/form-pesan/check-voucher', [LandingController::class, 'checkVoucher'])->middleware('throttle:30,1')->name('sewa.check-voucher');
Route::get('/check-product-stock', [LandingController::class, 'checkStock'])->name('products.check-stock');

Route::middleware(['auth', 'verified', RequireAdmin::class])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('admin/testimoni', [TestimonialController::class, 'index'])->name('admin.testimonials');
    Route::post('admin/testimoni/{testimonial}/publication', [TestimonialController::class, 'publication'])->name('admin.testimonials.publication');
    Route::post('admin/dashboard/holiday', [DashboardController::class, 'updateHoliday'])->name('admin.dashboard.holiday');

    // Catalog CRUD
    Route::get('admin/katalog', [KatalogController::class, 'index'])->name('admin.katalog');
    Route::get('admin/katalog/export', [KatalogController::class, 'export'])->name('admin.katalog.export');
    Route::post('admin/katalog', [KatalogController::class, 'store'])->name('admin.katalog.store');
    Route::put('admin/katalog/{katalog}', [KatalogController::class, 'update'])->name('admin.katalog.update');
    Route::delete('admin/katalog/{katalog}', [KatalogController::class, 'destroy'])->name('admin.katalog.destroy');

    // Product CRUD
    Route::post('admin/product', [ProductController::class, 'store'])->name('admin.product.store');
    Route::put('admin/product/{product}', [ProductController::class, 'update'])->name('admin.product.update');
    Route::delete('admin/product/{product}', [ProductController::class, 'destroy'])->name('admin.product.destroy');

    // Booking actions
    Route::get('admin/request', [RequestController::class, 'index'])->name('admin.request');
    Route::post('admin/request/{sewa}/confirm', [RequestController::class, 'confirm'])->name('admin.request.confirm');
    Route::post('admin/request/{sewa}/reject', [RequestController::class, 'reject'])->name('admin.request.reject');

    Route::get('admin/penyewa', [PenyewaController::class, 'index'])->name('admin.penyewa');
    Route::post('admin/penyewa/{sewa}/activate', [PenyewaController::class, 'activateRental'])->name('admin.penyewa.activate');
    Route::post('admin/penyewa/{sewa}/return', [PenyewaController::class, 'returnRental'])->name('admin.penyewa.return');
    Route::post('admin/penyewa/{sewa}/finish-washing', [PenyewaController::class, 'finishWashing'])->name('admin.penyewa.finishWashing');
    Route::post('admin/penyewa/{sewa}/cancel', [PenyewaController::class, 'cancel'])->name('admin.penyewa.cancel');
    Route::put('admin/penyewa/{sewa}', [PenyewaController::class, 'update'])->name('admin.penyewa.update');

    // Keuangan (Pengeluaran & Pemasukan)
    Route::get('admin/keuangan', [KeuanganController::class, 'index'])->name('admin.keuangan');
    Route::post('admin/keuangan', [KeuanganController::class, 'store'])->name('admin.keuangan.store');
    Route::put('admin/keuangan/{keuangan}', [KeuanganController::class, 'update'])->name('admin.keuangan.update');
    Route::post('admin/keuangan/books/{month}/note', [KeuanganController::class, 'saveBookNote'])->name('admin.keuangan.book-note');
    Route::delete('admin/keuangan/{keuangan}', [KeuanganController::class, 'destroy'])->name('admin.keuangan.destroy');

    Route::redirect('dashboard', 'admin/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/member/login', [MemberAuthController::class, 'loginForm'])->name('member.login');
    Route::post('/member/login', [MemberAuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/member/register', [MemberAuthController::class, 'registerForm'])->name('member.register');
    Route::post('/member/register', [MemberAuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::middleware(['auth', RequireMember::class])->prefix('member')->name('member.')->group(function () {
    Route::get('/', [MemberController::class, 'index'])->name('dashboard');
    Route::post('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::get('/password', [MemberController::class, 'passwordForm'])->name('password.edit');
    Route::post('/password', [MemberController::class, 'password'])->middleware('throttle:5,1')->name('password.update');
    Route::post('/rentals/{sewa}/redeem', [MemberController::class, 'redeem'])->name('redeem');
});
Route::post('/member/return-admin', [MemberImpersonationController::class, 'stop'])->middleware('auth')->name('member.impersonation.stop');
Route::middleware(['auth', 'verified', RequireAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/members', [AdminMemberController::class, 'index'])->name('members.index');
    Route::get('/members/{member}', [AdminMemberController::class, 'show'])->name('members.show');
    Route::post('/members/{member}/login', [MemberImpersonationController::class, 'start'])->middleware('throttle:20,1')->name('members.login');
    Route::post('/members/{member}/status', [AdminMemberController::class, 'status'])->name('members.status');
    Route::post('/members/{member}/password', [AdminMemberController::class, 'password'])->middleware('throttle:5,1')->name('members.password');
    Route::post('/members/{member}/points', [AdminMemberController::class, 'adjust'])->name('members.points');
    Route::post('/redemptions/{redemption}', [AdminMemberController::class, 'review'])->name('redemptions.review');
    Route::get('/point-rules', [AdminMemberController::class, 'rules'])->name('point-rules');
    Route::post('/point-rules', [AdminMemberController::class, 'storeRule'])->name('point-rules.store');
    Route::get('/leaderboard', [AdminMemberController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    Route::post('/vouchers/{voucher}/status', [VoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::get('/penyewa/{sewa}/detail', [RentalControlController::class, 'show'])->name('rentals.show');
    Route::post('/penyewa/{sewa}/payment', [RentalControlController::class, 'pay'])->name('rentals.pay');
    Route::post('/penyewa/{sewa}/refund', [RentalControlController::class, 'refund'])->name('rentals.refund');
    Route::get('/reports/trend', [RentalControlController::class, 'trend'])->name('reports.trend');
    Route::get('/reports/stock', [RentalControlController::class, 'stock'])->name('reports.stock');
});

require __DIR__.'/settings.php';
