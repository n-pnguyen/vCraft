<?php

// AJAX nội bộ /ajax/..., dùng phiên + header X-CSRF-TOKEN (HD 9.6)
// Middleware gắn theo từng route: gợi ý tìm kiếm thì công khai, upload ảnh thì cần auth.

use App\Http\Controllers\Ajax\ImageController;
use Illuminate\Support\Facades\Route;

Route::prefix('ajax')->name('ajax.')->group(function () {
    Route::post('anh', [ImageController::class, 'store'])
        ->middleware('auth')
        ->name('images.store');
});
