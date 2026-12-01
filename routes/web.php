<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\BookcatController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\LocalDemoLogin;
use App\Models\Menu;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

if (app()->isLocal()) {
    Route::get('/login', fn () => redirect('/dev/login'))->name('login');

    Route::get('/dev/login', fn () => redirect('/dev/menu'))
        ->middleware(LocalDemoLogin::class);

    Route::get('/dev/menu', fn () => view('dev.menu', ['menus' => Menu::all()]))
        ->middleware('auth');
} else {
    Route::get('/login', [BookcatController::class, 'loginform'])->name('loginform');
}

Route::post('/login', [BookcatController::class, 'loginProcess'])
    ->name(app()->isLocal() ? 'login.process' : 'login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminMenuController::class, 'index'])->name('dashboard');

    Route::get('/menus/create', [AdminMenuController::class, 'create'])->name('menus.create');
    Route::post('/menus', [AdminMenuController::class, 'store'])->name('menus.store');
    Route::get('/menus/{menu}/edit', [AdminMenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{menu}', [AdminMenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('menus.destroy');
});

// Lokal memakai user demo; deployment tetap mensyaratkan autentikasi.
Route::middleware(app()->isLocal() ? [LocalDemoLogin::class] : ['auth'])->group(function () {
    Route::get('/pemesanan', [OrderController::class, 'index'])->name('pemesanan');
    Route::get('/pemesanan/slots', [OrderController::class, 'slots'])->name('orders.slots');
    Route::post('/pemesanan', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{order}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
});
