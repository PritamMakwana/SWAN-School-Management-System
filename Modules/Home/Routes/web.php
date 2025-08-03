<?php

use Illuminate\Support\Facades\Route;
use Modules\Home\Http\Controllers\FeaturesController;
use Modules\Home\Http\Controllers\HomeSlidersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => 'admin',  'middleware' => ['auth']], function () {
    Route::resource('home-sliders', HomeSlidersController::class)->names('home.sliders');
    Route::resource('features', FeaturesController::class)->names('features');
});
