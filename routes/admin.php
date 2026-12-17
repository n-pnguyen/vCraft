<?php

// Khu quản trị /quan-tri, tên route admin.* (HD 9.5)

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArtisanApprovalController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\QuoteMonitorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ModerationController;
use Illuminate\Support\Facades\Route;

Route::prefix('quan-tri')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/kiem-duyet', [ModerationController::class, 'index'])->name('moderation.index');
    Route::patch('/kiem-duyet/{type}/{id}/an', [ModerationController::class, 'hide'])->whereIn('type', ['san-pham', 'lo'])->whereNumber('id')->name('moderation.hide');
    Route::patch('/kiem-duyet/{type}/{id}/hien', [ModerationController::class, 'unhide'])->whereIn('type', ['san-pham', 'lo'])->whereNumber('id')->name('moderation.unhide');
    // C06: dashboard số liệu (StatsRepository – PDO) và nhật ký hoạt động
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/nhat-ky', [ActivityLogController::class, 'index'])->name('logs.index');

    // C01: duyệt hộ (nút Duyệt/Từ chối gọi AJAX trong routes/ajax.php, D14)
    Route::get('/duyet-ho', [ArtisanApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/duyet-ho/{user}/giay-xac-nhan', [ArtisanApprovalController::class, 'proof'])->name('approvals.proof');

    // C01: quản lý người dùng, chỉ index/create/store (bỏ destroy vì workshops.user_id chặn xóa)
    Route::resource('nguoi-dung', UserController::class)
        ->only(['index', 'create', 'store'])
        ->parameters(['nguoi-dung' => 'user'])
        ->names('users');
    // Khóa/mở: jQuery $.ajax gửi JSON (409 khi xung đột), form web thì quay lại trang
    Route::patch('/nguoi-dung/{user}/khoa', [UserController::class, 'lock'])->name('users.lock');
    Route::patch('/nguoi-dung/{user}/mo-khoa', [UserController::class, 'unlock'])->name('users.unlock');

    // C02, C03: tin tức cộng đồng; bỏ show vì xem tin ở trang công khai news.show (D18, D26)
    Route::resource('tin-tuc', NewsController::class)
        ->except(['show'])
        ->parameters(['tin-tuc' => 'news'])
        ->names('news');

    // C05: giám sát yêu cầu báo giá; mời thêm hộ / hủy gọi bằng jQuery $.ajax (409 khi xung đột, D13)
    Route::get('/bao-gia', [QuoteMonitorController::class, 'index'])->name('quotes.index');
    Route::post('/bao-gia/{quote}/moi-them', [QuoteMonitorController::class, 'invite'])->name('quotes.invite');
    Route::patch('/bao-gia/{quote}/huy', [QuoteMonitorController::class, 'cancel'])->name('quotes.cancel');
});
