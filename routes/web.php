<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));
Route::middleware('guest')->group(function () {
    Route::get('/loginpage', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/loginpage', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/registerpage', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registerpage', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
    Route::get('/forgotpasswordpage', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgotpasswordpage', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');
});

Route::get('/homepage', [ShopController::class, 'home'])->name('home');
Route::get('/pesanan', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/products/{product}/foto', [ShopController::class, 'photo'])->name('products.photo');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resend'])
        ->middleware('throttle:3,1,verify')->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ShopController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan-{category}', [ShopController::class, 'create'])->where('category','kaos|kemeja|jaket')->name('orders.create');
    Route::get('/keranjang', [ShopController::class, 'index'])->name('orders.index');
    Route::post('/orders', [ShopController::class, 'store'])->name('orders.store');
    Route::get('/keranjang/{order}', [ShopController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit', [ShopController::class, 'edit'])->name('orders.edit');
    Route::patch('/orders/{order}', [ShopController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [ShopController::class, 'destroy'])->name('orders.destroy');
    Route::post('/orders/{order}/bayar', [ShopController::class, 'pay'])->name('orders.pay');
    Route::get('/orders/{order}/file/{kind}', [ShopController::class, 'file'])->where('kind','desain|bukti')->name('orders.file');
    Route::get('/qris', [ShopController::class, 'qris'])->name('qris');

    Route::middleware('can:admin')->group(function () {
        Route::post('/admin/qris', [AdminController::class, 'upload'])->name('qris.upload');
        Route::post('/products', [AdminController::class, 'store'])->name('products.store');
        Route::patch('/products/{product}', [AdminController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminController::class, 'destroy'])->name('products.destroy');
        Route::patch('/admin/orders/{order}', [AdminController::class, 'status'])->name('orders.status');
        Route::post('/admin/accounts', [AdminController::class, 'account'])->name('admin.account');
    });
});
