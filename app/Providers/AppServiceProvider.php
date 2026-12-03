<?php

namespace App\Providers;

use App\Services\ImageProcessor;
use App\Services\ImageService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // GT 6.2.8: phụ thuộc interface để các controller không gắn chặt với thư viện ảnh.
        $this->app->bind(ImageProcessor::class, ImageService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // URL resource tiếng Việt: /tao, /sua thay cho /create, /edit (docs/05)
        Route::resourceVerbs(['create' => 'tao', 'edit' => 'sua']);
    }
}
