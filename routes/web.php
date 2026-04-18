<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductOptionController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
}); 

Route::get('/shop', [CustomerProductController::class, 'index'])
    ->name('shop.index');

/**
 * ⚠️ IMPORTANT:
 * Route yang lebih spesifik HARUS di atas
 */
Route::get('/shop/{product:slug}/stock', [CustomerProductController::class, 'getStock'])
    ->name('shop.stock');

Route::get('/shop/{product:slug}', [CustomerProductController::class, 'show'])
    ->name('shop.show');


/*
|--------------------------------------------------------------------------
| 2. AUTH ROUTES (USER LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

        Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

});

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER ROUTES
    |--------------------------------------------------------------------------
    */
   Route::prefix('customer')->name('customer.')->group(function () {

    // Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])
        ->name('cart.remove');
   

        // Checkout
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'process'])
            ->name('checkout.process');

        // Orders
        Route::get('/orders', [CustomerOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])
            ->name('orders.show');
    });
});


/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('categories', CategoryController::class);
        Route::resource('products', AdminProductController::class);

        // Product Options
        Route::post('/products/{product}/options', [ProductOptionController::class, 'store'])
            ->name('products.options.store');

        Route::delete('/products/{product}/options/{option}', [ProductOptionController::class, 'destroy'])
            ->name('products.options.destroy');

        // Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
    });

require __DIR__ . '/auth.php';
