<?php

use Illuminate\Support\Facades\Route;
use Modules\School\Http\Controllers\SchoolApiController;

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


Route::prefix('school')->group(function () {
    Route::post('/get', [SchoolApiController::class, 'getSchoolData']);
    Route::get('/recent', [SchoolApiController::class, 'getRecentSchools']);
});
