<?php

// Khu nghệ nhân /xuong, tên route artisan.* (HD 9.3)

use Illuminate\Support\Facades\Route;

Route::prefix('xuong')->name('artisan.')->middleware(['auth', 'role:artisan'])->group(function () {
    // Trang tạm (S1-1) để kiểm thử "vào đúng khu"; thay bằng Artisan\DashboardController@index
    Route::view('/', 'artisan.dashboard')->name('dashboard');
});
