<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\User\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin', [DashboardController::class, 'admin'])->middleware('role:admin')->name('admin.dashboard');
    Route::get('/kasir', [DashboardController::class, 'kasir'])->middleware('role:kasir')->name('kasir.dashboard');
    Route::get('/user', [DashboardController::class, 'user'])->middleware('role:user')->name('user.dashboard');

    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/catalog', [ShopController::class, 'catalog'])->name('catalog');
        Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
        Route::post('/cart/{product}', [ShopController::class, 'addToCart'])->name('cart.add');
        Route::patch('/cart', [ShopController::class, 'updateCart'])->name('cart.update');
        Route::delete('/cart/{productId}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [ShopController::class, 'processCheckout'])->name('checkout.process');
        Route::get('/orders', [ShopController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}/receipt', [ShopController::class, 'receipt'])->name('receipt');
    });

    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/orders', [CashierOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CashierOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [CashierOrderController::class, 'updateStatus'])->name('orders.update');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource('users', UserManagementController::class)->except(['show']);
    });
});
