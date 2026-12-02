<?php

// Khu người mua /tai-khoan, tên route buyer.* (HD 9.4)

use Illuminate\Support\Facades\Route;

Route::prefix('tai-khoan')->name('buyer.')->middleware(['auth', 'role:buyer'])->group(function () {
    //
});
