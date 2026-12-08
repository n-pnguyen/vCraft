<?php

// Khu người mua /tai-khoan, tên route buyer.* (HD 9.4)

use App\Http\Controllers\Buyer\QuoteRequestController;
use Illuminate\Support\Facades\Route;

Route::prefix('tai-khoan')->name('buyer.')->middleware(['auth', 'role:buyer'])->group(function () {
    // B03, B04 (?ho={slug} → direct), T03
    Route::patch('/yeu-cau-bao-gia/{quote}/gui', [QuoteRequestController::class, 'send'])->name('quotes.send');
    Route::patch('/yeu-cau-bao-gia/{quote}/huy', [QuoteRequestController::class, 'cancel'])->name('quotes.cancel');
    Route::resource('/yeu-cau-bao-gia', QuoteRequestController::class)
        ->parameters(['yeu-cau-bao-gia' => 'quote'])
        ->names('quotes');
});
