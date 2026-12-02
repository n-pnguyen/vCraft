<?php

// Khu quản trị /quan-tri, tên route admin.* (HD 9.5)

use Illuminate\Support\Facades\Route;

Route::prefix('quan-tri')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Trang tạm (S1-1); S1-2 đổi sang layouts.admin, S3-3 thay bằng Admin\DashboardController@index
    Route::view('/', 'admin.dashboard')->name('dashboard');
});
