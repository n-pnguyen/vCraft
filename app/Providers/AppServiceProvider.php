<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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
