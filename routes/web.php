<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\LocalDemoLogin;

// Modul Pemesanan & Checkout (Customer Order Flow)
// Lokal: auto-login user demo. Selain lokal: wajib login (middleware auth).
Route::middleware(app()->isLocal() ? [LocalDemoLogin::class] : ['auth'])->group(function () {
    Route::get('/pemesanan', [OrderController::class, 'index'])->name('pemesanan');
    Route::get('/pemesanan/slots', [OrderController::class, 'slots'])->name('orders.slots');
    Route::post('/pemesanan', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{order}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
});
