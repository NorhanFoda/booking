<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {
    Route::post('register', RegisterController::class);
    Route::post('login', LoginController::class);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('book', BookingController::class);
    Route::post('pay', [PaymentController::class, 'pay']);
});

Route::post('confirm-payment', [PaymentController::class, 'confirmPayment']);