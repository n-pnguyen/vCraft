<?php

// Trang công khai, không cần đăng nhập (HD 9.1, B06)

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\WorkshopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/ho-san-xuat', [WorkshopController::class, 'index'])->name('workshops.index');
Route::get('/ho-san-xuat/{workshop:slug}', [WorkshopController::class, 'show'])->name('workshops.show');
Route::get('/cau-chuyen/{post:slug}', [PostController::class, 'show'])->name('posts.show');
