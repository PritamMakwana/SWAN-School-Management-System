<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\UserDetailsController;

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

Route::group(['prefix' => 'user'], function () {
    Route::post('/signup', 'MobileAuthController@signup');
    Route::post('/verify-email-otp', 'MobileAuthController@verifyOtp');
    Route::post('/login', 'MobileAuthController@login');
    Route::post('/send-otp', 'MobileAuthController@sendOtp');
    Route::post('/reset-password', 'MobileAuthController@resetPassword');
});
Route::group(['prefix' => 'user', 'middleware' => ['auth:user']], function () {
    Route::post('/add-user-details', [UserDetailsController::class, 'store']);
    Route::post('/user-details-update', [UserDetailsController::class, 'update']);
    Route::post('/delete-user', [UserDetailsController::class, 'deleteUser']);
});

