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

// user.index
Route::group(['prefix' => 'users'], function () {

    //userType > Parents and teacher Routes
    Route::get('/{type}', 'UserController@index')->name('user.index');
    Route::get('/parent-details/{id}', 'UserController@parentDetailShow')->name('user.parent.view');
    Route::get('/turor-details/{id}', 'UserController@turorDetailShow')->name('user.turor.view');


    Route::post('store', 'UserController@store')->name('user.store');
    Route::get('delete/{id}', 'UserController@destroy')->name('user.destroy');
    Route::get('edit/{id}', 'UserController@edit')->name('user.edit');
    Route::post('update', 'UserController@update')->name('user.update');
});
