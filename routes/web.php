<?php

use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/customers')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/customers', [DirectoryController::class, 'customers'])->name('customers');
    Route::get('/accounts', [DirectoryController::class, 'accounts'])->name('accounts');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
