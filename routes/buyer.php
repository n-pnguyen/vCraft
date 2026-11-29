<?php

// Khu người mua /tai-khoan, tên route buyer.* (HD 9.4)

use Illuminate\Support\Facades\Route;

// Thêm 'role:buyer' vào middleware khi đã có middleware role
Route::prefix('tai-khoan')->name('buyer.')->middleware(['auth'])->group(function () {
    //
});
