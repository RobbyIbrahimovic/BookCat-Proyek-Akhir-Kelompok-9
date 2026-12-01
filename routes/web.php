<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\BookcatController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
// use App\Http\Controllers\ReportController; // Temporarily disabled until order features are ready.
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::get('/login', [BookcatController::class, 'loginform'])->name('loginform');
Route::post('/login', [BookcatController::class, 'loginProcess'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminMenuController::class, 'index'])->name('dashboard');

    Route::get('/menus/create', [AdminMenuController::class, 'create'])->name('menus.create');
    Route::post('/menus', [AdminMenuController::class, 'store'])->name('menus.store');
    Route::get('/menus/{menu}/edit', [AdminMenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{menu}', [AdminMenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('menus.destroy');

    // Matiiin sementara sampe order jadi
    // Route::patch('/orders/{order}/status', [AdminMenuController::class, 'updateOrderStatus'])
    //     ->name('orders.updateStatus');
    // Route::get('/report', [ReportController::class, 'index'])->name('report');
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

    Route::get('/dev/menu', fn () => view('dev.menu', ['menus' => App\Models\Menu::all()]))
        ->middleware('auth');
}
