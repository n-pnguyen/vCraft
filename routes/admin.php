<?php

// Khu quản trị /quan-tri, tên route admin.* (HD 9.5)

use Illuminate\Support\Facades\Route;

// Thêm 'role:admin' vào middleware khi đã có middleware role
Route::prefix('quan-tri')->name('admin.')->middleware(['auth'])->group(function () {
    //
});
