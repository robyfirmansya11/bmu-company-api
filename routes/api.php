<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CareerController;
use App\Http\Controllers\Api\ContactUsController;


Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show']);

Route::prefix('careers')->group(function () {
    Route::get('/', [CareerController::class, 'index']);
    Route::get('/{slug}', [CareerController::class, 'show']);
});

Route::post('/contact-us', [ContactUsController::class, 'store'])
    ->middleware('throttle:10,1');

    Route::get('/ping', function () {
    return 'API OK';
});
