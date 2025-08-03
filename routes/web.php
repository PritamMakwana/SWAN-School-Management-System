<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManualCPdfGenerator;
use App\Http\Controllers\ManualAPdfGenerator;
use App\Http\Controllers\ManualBPdfGenerator;
use App\Http\Controllers\ResetCertificateNumberController;
use Illuminate\Support\Facades\Auth;
use Modules\Home\Http\Controllers\HomeSliderController;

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


Route::get('/', [FrontController::class, 'index'])->name('front.index');
//Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard')->middleware('auth');

/*----------------- Auth Routes -----------------------*/

Route::post('login', [LoginController::class, 'login'])->name('login');
Auth::routes();
Route::get('logout', [LoginController::class, 'logout'])->name('get.logout');

