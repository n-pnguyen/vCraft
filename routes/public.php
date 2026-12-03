<?php

// Trang công khai, không cần đăng nhập (HD 9.1, B06)

use Illuminate\Support\Facades\Route;

// Trang tạm; thay bằng Public\HomeController@index (B09, B13)
Route::view('/', 'public.home')->name('home');
