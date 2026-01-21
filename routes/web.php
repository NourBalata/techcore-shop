<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/products', 'products')->name('products');
    Route::view('/cart', 'cart')->name('cart');
    Route::view('/profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';