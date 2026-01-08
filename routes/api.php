<?php

use App\Http\Controllers\MessageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('app.auth')->prefix('messages')->group(function () {
    Route::post('/sms', [MessageController::class, 'sendSms']);
    Route::post('/email', [MessageController::class, 'sendEmail']);
    Route::post('/bulk', [MessageController::class, 'sendBulk']);
});
