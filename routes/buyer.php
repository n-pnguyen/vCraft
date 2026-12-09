<?php

// Khu người mua /tai-khoan, tên route buyer.* (HD 9.4)

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Buyer\AccountSettingsController;

Route::prefix('tai-khoan')->name('buyer.')->middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/cai-dat', [AccountSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/cai-dat', [AccountSettingsController::class, 'update'])->name('settings.update');
    Route::put('/cai-dat/mat-khau', [AccountSettingsController::class, 'updatePassword'])->name('settings.password.update');
});
