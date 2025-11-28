<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PaymentController; // <-- Tambahan
use Illuminate\Support\Facades\Route;

// =======================
// FRONT PAGE
// =======================
Route::get('/', [FrontController::class, 'index'])->name('front.index');

Route::get('/search', [FrontController::class, 'search'])->name('front.search');

Route::get('/browse/{category:slug}', [FrontController::class, 'category'])->name('front.category');

Route::get('/details/{shoe:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/checkout/{shoe:slug}', [FrontController::class, 'checkoutStep1'])->name('front.checkout');

Route::post('/checkout/step1/{shoe:slug}', [FrontController::class, 'checkoutStep2'])->name('front.checkout.step2');
Route::post('/checkout/step2/{shoe:slug}', [FrontController::class, 'checkoutStep3'])->name('front.checkout.step3');
Route::post('/checkout/step3/{shoe:slug}', [FrontController::class, 'checkoutStep4'])->name('front.checkout.step4');

Route::post('/order-finished/{shoe:slug}', [FrontController::class, 'orderFinished'])->name('front.order-finished');
Route::get('/order-finished/{shoe:slug}', [FrontController::class, 'orderFinished']);

Route::get('/delivery', [FrontController::class, 'delivery'])->name('front.delivery');

Route::post('/validate-promo', [FrontController::class, 'validatePromo'])->name('front.validate-promo');

// =======================
// ORDER PROCESS
// =======================
Route::get('/order/begin/{shoe:slug}', [OrderController::class, 'saveOrder'])->name('front.save_order');

// fixed route
Route::get('/order/booking/{id}', [OrderController::class, 'booking'])->name('front.booking');

Route::get('/order/booking/customer-data', [OrderController::class, 'customerData'])->name('front.customer_data');
Route::post('/order/booking/customer-data/save', [OrderController::class, 'saveCustomerData'])->name('front.save_customer_data');

Route::get('/order/payment', [OrderController::class, 'payment'])->name('front.payment');
Route::post('/order/payment/confirm', [OrderController::class, 'paymentConfirm'])->name('front.payment_confirm');

// fixed route
Route::get('/order/finished/{productTransaction:id}', [OrderController::class, 'orderFinished'])->name('front.order_finished');


// =======================
// MIDTRANS PAYMENT ROUTES
// =======================

// 1. Generate Snap Token
Route::post('/payment', [PaymentController::class, 'createPayment'])->name('midtrans.pay');

// 2. Test Page (opsional, buat cek tombol bayar)
Route::get('/payment-test', function () {
    return view('payment');
});

// 3. Callback dari Midtrans
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');
