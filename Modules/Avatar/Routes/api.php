<?php

use Illuminate\Support\Facades\Route;
use Modules\Avatar\Http\Controllers\AvatarApiContollerController;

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

Route::group(['prefix' => 'avatar'], function () {
    Route::get('/get', [AvatarApiContollerController::class, 'getAvatarData']);
});
