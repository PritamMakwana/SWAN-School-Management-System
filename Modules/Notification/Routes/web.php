<?php

use Illuminate\Support\Facades\Route;
use Modules\Notification\Http\Controllers\NotificationController;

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

Route::group(['prefix' => 'admin/notification',  'middleware' => ['auth']], function () {
    Route::get('/', [NotificationController::class, 'index'])->name('admin.notification');
    Route::post('/store', [NotificationController::class, 'store'])->name('admin.notification.store');
    Route::get('/edit/{id}', [NotificationController::class, 'edit'])->name('admin.notification.edit');
    Route::post('/update/{id}', [NotificationController::class, 'update'])->name('admin.notification.update');
    Route::delete('/delete/{id}', [NotificationController::class, 'destroy'])->name('admin.notification.delete');
});
