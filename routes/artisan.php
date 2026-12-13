<?php

// Khu nghệ nhân /xuong, tên route artisan.* (HD 9.3)

use App\Http\Controllers\Artisan\BidController;
use App\Http\Controllers\Artisan\CertificateController;
use App\Http\Controllers\Artisan\GalleryController;
use App\Http\Controllers\Artisan\LotController;
use App\Http\Controllers\Artisan\MaterialBatchController;
use App\Http\Controllers\Artisan\ProductController;
use App\Http\Controllers\Artisan\ProfileController;
use App\Http\Controllers\Artisan\PostController;
use App\Http\Controllers\Artisan\QrPrintController;
use App\Http\Controllers\Artisan\QuoteInboxController;
use Illuminate\Support\Facades\Route;

Route::prefix('xuong')->name('artisan.')->middleware(['auth', 'role:artisan'])->group(function () {
    // Trang tạm (S1-1) để kiểm thử "vào đúng khu"; thay bằng Artisan\DashboardController@index
    Route::view('/', 'artisan.dashboard')->name('dashboard');
    Route::get('/ho-so', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/ho-so', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/anh-xuong', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/anh-xuong/{image}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::resource('/chung-nhan', CertificateController::class)
        ->parameters(['chung-nhan' => 'certificate'])
        ->names('certificates');
    Route::resource('/san-pham', ProductController::class)
        ->except('show')
        ->parameters(['san-pham' => 'product'])
        ->names('products');
    Route::patch('/lo-san-xuat/{lot}/cong-khai', [LotController::class, 'publish'])->name('lots.publish');
    Route::get('/lo-san-xuat/{lot}/in-qr', [QrPrintController::class, 'show'])->name('lots.print');
    Route::resource('/lo-san-xuat', LotController::class)
        ->except('show')
        ->parameters(['lo-san-xuat' => 'lot'])
        ->names('lots');
    Route::resource('/nguyen-lieu', MaterialBatchController::class)
        ->except('show')
        ->parameters(['nguyen-lieu' => 'material'])
        ->names('materials');
    Route::resource('/bai-viet', PostController::class)
        ->except('show')
        ->parameters(['bai-viet' => 'post'])
        ->names('posts');
    // A03, T04: hộp thư báo giá + gửi/sửa/rút chào giá ({quote} = id yêu cầu)
    Route::get('/bao-gia', [QuoteInboxController::class, 'index'])->name('quotes.index');
    Route::get('/bao-gia/{quote}', [QuoteInboxController::class, 'show'])->name('quotes.show');
    Route::post('/bao-gia/{quote}/chao-gia', [BidController::class, 'store'])->name('bids.store');
    Route::put('/bao-gia/{quote}/chao-gia', [BidController::class, 'update'])->name('bids.update');
    Route::delete('/bao-gia/{quote}/chao-gia', [BidController::class, 'destroy'])->name('bids.destroy');
    // T03: hộ được chọn nhận đơn + chọn lô ({bid} = id chào giá)
    Route::patch('/chao-gia/{bid}/xac-nhan', [BidController::class, 'confirm'])->name('bids.confirm');
});
