<?php

use Illuminate\Http\Request;
use Modules\Profile\Http\Controllers\ProfileApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::prefix('profile')->middleware('auth:user')->group(function () {
    Route::get('get', [ProfileApiController::class, 'show']);
    Route::POST('update', [ProfileApiController::class, 'update']);
});
