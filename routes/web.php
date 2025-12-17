<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsController;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');


});

Route::get('/test-mail', function () {
    Mail::raw('TEST EMAIL OK', function ($msg) {
        $msg->to('it@bumimorowaliutama.com')
            ->subject('Test Mail Laravel');
    });

    return 'MAIL SENT';
});

// Route::prefix('api')->group(function () {
//     Route::get('/news', [NewsController::class, 'index']);
//     Route::get('/news/{id}', [NewsController::class, 'show']);
// });
