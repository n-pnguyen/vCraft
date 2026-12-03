<?php

// AJAX nội bộ /ajax/..., dùng phiên + header X-CSRF-TOKEN (HD 9.6)
// Middleware gắn theo từng route: gợi ý tìm kiếm thì công khai, upload ảnh thì cần auth.

use App\Http\Controllers\Admin\ArtisanApprovalController;
use Illuminate\Support\Facades\Route;

Route::prefix('ajax')->name('ajax.')->group(function () {
    // C01: Admin duyệt / từ chối hộ bằng jQuery $.ajax (S1-2, D14)
    Route::middleware(['auth', 'role:admin'])->prefix('quan-tri')->name('admin.')->group(function () {
        Route::patch('/duyet-ho/{user}', [ArtisanApprovalController::class, 'approve'])->name('approvals.approve');
        Route::patch('/duyet-ho/{user}/tu-choi', [ArtisanApprovalController::class, 'reject'])->name('approvals.reject');
    });
});
