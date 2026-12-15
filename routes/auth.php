<?php

// Xác thực: /dang-nhap, /dang-xuat, /dang-ky, /dang-ky-ho-san-xuat (HD 9.2)

use App\Http\Controllers\Auth\ArtisanApplicationController;
use App\Http\Controllers\Auth\BuyerRegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'create'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')     // GT 8.2.3: tối đa 5 lần/phút
        ->name('login.store');

    Route::get('/dang-ky', [BuyerRegisterController::class, 'create'])->name('register.buyer');
    Route::post('/dang-ky', [BuyerRegisterController::class, 'store'])->name('register.buyer.store');

    Route::get('/dang-ky-ho-san-xuat', [ArtisanApplicationController::class, 'create'])->name('register.artisan');
    Route::post('/dang-ky-ho-san-xuat', [ArtisanApplicationController::class, 'store'])->name('register.artisan.store');
});

Route::post('/dang-xuat', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware('auth')->prefix('tai-khoan')->name('account.')->group(function () {
    Route::get('/thong-tin', [AccountController::class, 'edit'])->name('edit');
    Route::put('/thong-tin', [AccountController::class, 'update'])->name('update');
    Route::put('/mat-khau', [AccountController::class, 'updatePassword'])->name('password.update');
});
