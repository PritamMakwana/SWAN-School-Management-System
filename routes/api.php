<?php

use App\Http\Controllers\Auth\MobileLoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


/*----------------- Auth Routes -----------------------*/
Route::post('user/login', [MobileLoginController::class, 'sendOtp']);
Route::post('user/login-email-otp-verify', [MobileLoginController::class, 'verifyOtp']);
// Route::post('verify-otp', [LoginController::class, 'verifyOtp'])->name('verifyOtp');
// Route::post('login', [LoginController::class, 'login'])->name('login');
// Auth::routes();
// Route::get('logout', [LoginController::class, 'logout'])->name('get.logout');
/*----------------- Auth Routes For Admin End -----------------------*/