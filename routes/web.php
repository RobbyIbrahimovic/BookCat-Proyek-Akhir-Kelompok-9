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
