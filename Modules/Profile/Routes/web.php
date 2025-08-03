<?php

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



Route::group(['prefix' => 'user/profile',  'middleware' => ['auth']], function () {
    Route::get('/', 'ProfileController@index')->name('profile.index');
    Route::post('update-profile', 'ProfileController@update')->name('profile.update');
});
