<?php

use App\Http\Controllers\Api\V1\WorkshopMapController;
use App\Http\Controllers\Api\V1\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::post('quiz/{question}/answer', [QuizController::class, 'answer'])->name('quiz.answer');
    Route::get('workshops/map', [WorkshopMapController::class, 'index'])->name('workshops.map');
});
