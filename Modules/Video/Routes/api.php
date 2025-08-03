<?php

use Illuminate\Support\Facades\Route;
use Modules\Video\Http\Controllers\VideoApiController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::group(['prefix' => 'video'], function () {
    Route::get('/get', [VideoApiController::class, 'getVideoData']);
    Route::post('/watched', [VideoApiController::class, 'updateWatched']);
});
