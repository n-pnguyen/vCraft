<?php

// Khu nghệ nhân /xuong, tên route artisan.* (HD 9.3)

use Illuminate\Support\Facades\Route;

// Thêm 'role:artisan' vào middleware khi đã có middleware role
Route::prefix('xuong')->name('artisan.')->middleware(['auth'])->group(function () {
    //
});
