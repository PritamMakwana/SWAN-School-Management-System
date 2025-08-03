<?php

use Illuminate\Support\Facades\Route;
use Modules\Avatar\Http\Controllers\AvatarController;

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


Route::group(['prefix' => 'admin/avatar',  'middleware' => ['auth']], function () {
    Route::get('/', [AvatarController::class, 'index'])->name('admin.avatar');
    Route::post('/store', [AvatarController::class, 'store'])->name('admin.avatar.store');
    Route::get('/edit/{id}', [AvatarController::class, 'edit'])->name('admin.avatar.edit');
    Route::post('/update/{id}', [AvatarController::class, 'update'])->name('admin.avatar.update');
    Route::delete('/delete/{id}', [AvatarController::class, 'destroy'])->name('admin.avatar.delete');
});
