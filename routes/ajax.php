<?php

// AJAX nội bộ /ajax/..., dùng phiên + header X-CSRF-TOKEN (HD 9.6)
// Middleware gắn theo từng route: gợi ý tìm kiếm thì công khai, upload ảnh thì cần auth.

use App\Http\Controllers\Admin\ArtisanApprovalController;
use App\Http\Controllers\Artisan\ImageUploadController;
use App\Http\Controllers\Artisan\MilestoneController;
use App\Http\Controllers\Buyer\BidDecisionController;
use App\Http\Controllers\Public\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('ajax')->name('ajax.')->group(function () {
    Route::get('/goi-y', [\App\Http\Controllers\Public\SearchController::class, 'suggest'])->name('suggest');
    Route::get('/san-pham', [ProductController::class, 'loadMore'])->name('products.index');
    // T07, T08: upload nhiều ảnh (S1-5)
    Route::post('anh', [ImageUploadController::class, 'store'])
        ->middleware(['auth', 'role:artisan'])
        ->name('images.store');

    Route::middleware(['auth', 'role:artisan'])->group(function () {
        Route::post('/lo/{lot}/moc', [MilestoneController::class, 'store'])->name('milestones.store');
        Route::put('/moc/{milestone}', [MilestoneController::class, 'update'])->name('milestones.update');
        Route::delete('/moc/{milestone}', [MilestoneController::class, 'destroy'])->name('milestones.destroy');
    });

    // B05: bảng so sánh chào giá tự làm mới 15 giây
    Route::get('/yeu-cau/{quote}/chao-gia', [BidDecisionController::class, 'index'])
        ->middleware(['auth', 'role:buyer'])
        ->name('quotes.bids');

    // C01: Admin duyệt / từ chối hộ bằng jQuery $.ajax (S1-2, D14)
    Route::middleware(['auth', 'role:admin'])->prefix('quan-tri')->name('admin.')->group(function () {
        Route::patch('/duyet-ho/{user}', [ArtisanApprovalController::class, 'approve'])->name('approvals.approve');
        Route::patch('/duyet-ho/{user}/tu-choi', [ArtisanApprovalController::class, 'reject'])->name('approvals.reject');
    });
});
