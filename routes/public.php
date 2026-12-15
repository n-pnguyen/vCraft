<?php

// Trang công khai, không cần đăng nhập (HD 9.1, B06)

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MapController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\WorkshopController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\TraceController;
use App\Http\Controllers\Public\MaterialController;
use Illuminate\Support\Facades\Route;

Route::view('/kham-pha', 'public.explore')->name('explore');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ban-do', [MapController::class, 'index'])->name('map');

Route::get('/tin-tuc', [\App\Http\Controllers\Public\NewsController::class, 'index'])->name('news.index');
Route::get('/tin-tuc/{news:slug}', [\App\Http\Controllers\Public\NewsController::class, 'show'])->name('news.show');

Route::get('/ho-san-xuat', [WorkshopController::class, 'index'])->name('workshops.index');
Route::get('/ho-san-xuat/{workshop:slug}', [WorkshopController::class, 'show'])->name('workshops.show');
Route::get('/cau-chuyen/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/san-pham', [ProductController::class, 'index'])->name('products.index');
Route::get('/san-pham/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/danh-muc/{category:slug}', [ProductController::class, 'byCategory'])->name('categories.show');
Route::get('/truy-xuat/{lot:qr_token}', [TraceController::class, 'lot'])->name('trace.lot');
Route::get('/nguyen-lieu/{material:qr_token}', [MaterialController::class, 'show'])->name('trace.material');
Route::get('/tim-kiem', [\App\Http\Controllers\Public\SearchController::class, 'index'])->name('search');
