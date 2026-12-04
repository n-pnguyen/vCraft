<?php

use App\Http\Controllers\Api\V1\WorkshopMapController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('workshops/map', [WorkshopMapController::class, 'index'])->name('workshops.map');
});
