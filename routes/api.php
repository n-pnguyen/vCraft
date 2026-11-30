<?php

use Illuminate\Support\Facades\Route;

// API công khai /api/v1 – chỉ đọc, không cần đăng nhập (docs/05 mục 9.7, D10)
// Tiền tố /api đã khai báo trong bootstrap/app.php; route thêm ở S1-3 theo khuôn:
// Route::prefix('v1')->name('api.v1.')->group(function () { ... });
