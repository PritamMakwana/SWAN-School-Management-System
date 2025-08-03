<?php

use CodeHunger\Admin\Seller\Http\Controllers\PaymentController;
use CodeHunger\Admin\Seller\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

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


 Route::group(['prefix' => 'order', 'middleware' => ['auth:user']], function () {
    Route::post('/get-parent-tutor-payment-transaction', [SellerController::class, 'index']);
    Route::post('/parent-tutor-payment-transaction', [SellerController::class, 'store']);
    Route::post('/update-parent-tutor-payment-transaction', [SellerController::class, 'updateParentTutorPaymentTransaction']);
    Route::post('/razorpay-generate-order-id', [PaymentController::class, 'razorpayGenerateOrderId']);
    Route::post('/razorpay-verify-payment-signature', [PaymentController::class, 'verifyPaymentSignature']);
    Route::post('/payment-history', [PaymentController::class, 'paymentHistory']);
});

