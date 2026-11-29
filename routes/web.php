<?php

use App\Http\Controllers\BookcatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [BookcatController::class, 'loginform'])->name('loginform');

Route::post('/login', [BookcatController::class, 'loginProcess'])->name('login');
