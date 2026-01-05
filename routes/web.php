<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLogin;
use App\Http\Controllers\Admin\Auth\RegisterController as AdminRegister;
use App\Http\Controllers\Customer\Auth\LoginController as CustomerLogin;
use App\Http\Controllers\Customer\Auth\RegisterController as CustomerRegister;

Route::get('/', function () {
    return view('landing');
});

Route::prefix('admin')->group(function () {

    Route::get('login', [AdminLogin::class, 'index'])->name('admin.login');
    Route::post('login', [AdminLogin::class, 'login']);

    Route::get('register', [AdminRegister::class, 'index'])->name('admin.register');
    Route::post('register', [AdminRegister::class, 'register']);

    Route::middleware('auth:admin')->group(function () {

        Route::get('dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
        Route::post('logout', [AdminLogin::class, 'logout'])->name('admin.logout');
    });
});

Route::prefix('customer')->group(function () {

    Route::get('login', [CustomerLogin::class, 'index'])->name('customer.login');
    Route::post('login', [CustomerLogin::class, 'login']);

    Route::get('register', [CustomerRegister::class, 'index'])->name('customer.register');
    Route::post('register', [CustomerRegister::class, 'register']);

    Route::middleware('auth:customer')->group(function () {
        Route::get('dashboard', fn () => view('customer.dashboard'))->name('customer.dashboard');
        Route::post('logout', [CustomerLogin::class, 'logout'])->name('customer.logout');
    });
});
