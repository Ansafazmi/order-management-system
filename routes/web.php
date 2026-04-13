<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\OrderController;
Route::get('/checkout', fn() => view('checkout'))->name('order.checkout');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// legacy route kept for compatibility
Route::post('/place-order', [OrderController::class, 'store'])->name('order.store');
