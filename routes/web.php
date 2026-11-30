<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

// Modul Pemesanan & Checkout (Customer Order Flow)
Route::middleware('auth')->group(function () {
    Route::get('/orders/slots', [OrderController::class, 'slots'])->name('orders.slots');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{order}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
});

// Khusus lokal: untuk mencoba alur pesan tanpa menunggu modul auth/menu tim lain.
if (app()->isLocal()) {
    Route::get('/login', fn () => redirect('/dev/login'))->name('login');

    Route::get('/dev/login', function () {
        Auth::login(App\Models\User::firstOrFail());

        return redirect('/dev/menu');
    });

    Route::get('/dev/menu', fn () => view('dev.menu', ['menus' => App\Models\Menu::where('is_available', true)->get()]))
        ->middleware('auth');
}
