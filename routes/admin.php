<?php

// Khu quản trị /quan-tri, tên route admin.* (HD 9.5)

use App\Http\Controllers\Admin\ArtisanApprovalController;
use Illuminate\Support\Facades\Route;

Route::prefix('quan-tri')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Trang tạm; S3-3 thay bằng Admin\DashboardController@index
    Route::view('/', 'admin.dashboard')->name('dashboard');

    // C01: duyệt hộ (nút Duyệt/Từ chối gọi AJAX trong routes/ajax.php, D14)
    Route::get('/duyet-ho', [ArtisanApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/duyet-ho/{user}/giay-xac-nhan', [ArtisanApprovalController::class, 'proof'])->name('approvals.proof');
});
