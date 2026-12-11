<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// ---- Public marketplace -------------------------------------------------
Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/products/{id}', [MarketplaceController::class, 'show'])->whereNumber('id')->name('products.show');

// ---- Cart (guests may add items; checkout needs an account) -------------
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{id}/add', [CartController::class, 'add'])->whereNumber('id')->name('cart.add');
Route::patch('/cart/{id}', [CartController::class, 'update'])->whereNumber('id')->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->whereNumber('id')->name('cart.remove');

// ---- Guests only --------------------------------------------------------
Route::middleware('guest.user')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ---- Logged-in users only ----------------------------------------------
Route::middleware('auth.user')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/dashboard/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/dashboard/items/{id}/edit', [ItemController::class, 'edit'])->whereNumber('id')->name('items.edit');
    Route::put('/dashboard/items/{id}', [ItemController::class, 'update'])->whereNumber('id')->name('items.update');
    Route::delete('/dashboard/items/{id}', [ItemController::class, 'destroy'])->whereNumber('id')->name('items.destroy');

    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
});
