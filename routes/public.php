<?php

// Trang công khai, không cần đăng nhập (HD 9.1, B06)

use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
