<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\BuyerAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| SHOP
|--------------------------------------------------------------------------
*/
Route::get('/', [ShopController::class, 'index'])->name('shop.index');

/*
|--------------------------------------------------------------------------
| CART
|--------------------------------------------------------------------------
*/
Route::post('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [BuyerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [BuyerAuthController::class, 'login']);
Route::get('/register', [BuyerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [BuyerAuthController::class, 'register']);

Route::post('/logout', [BuyerAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [ShopController::class, 'processCheckout'])->name('checkout.process');
});

/*
|--------------------------------------------------------------------------
| PAYMENT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/payments/success', [PaymentController::class, 'success'])
        ->name('payment.success');
    Route::get('/payments/history', [PaymentController::class, 'history'])
        ->name('payment.history');

});

/*
|--------------------------------------------------------------------------
| RIWAYAT PEMBELIAN (INI YANG DIPAKAI UI)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/riwayat-pembelian', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/riwayat-pembelian/{order}/pdf', [OrderController::class, 'pdf'])
        ->name('orders.pdf');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->name('orders.destroy');
});
