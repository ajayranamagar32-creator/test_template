<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OrderController; 

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\ReviewController;

Route::middleware('auth')->group(function () {
    Route::post('/product/{product}/review', [ReviewController::class, 'store'])->name('product.review.store');
});



Route::controller(FrontendController::class)->group(function () {

    Route::get('/', 'index')->name('home');
    Route::get('/product/{product}', 'show')->name('product.show');
    Route::get('/category/{category}', 'category')->name('category.show');
});




Route::controller(AuthController::class)->group(function () {

    Route::get('register','showRegisterForm')->name('register');
    Route::post('register','register');

    Route::get('login','showLoginForm')->name('login');
    Route::post('login','login');

    Route::post('logout','logout')->name('logout');
});



Route::middleware('auth')->group(function () {

    // CART
    Route::post('/cart/add/{id}', [FrontendController::class,'addToCart'])->name('cart.add');
    Route::get('/cart', [FrontendController::class,'cart'])->name('cart.index');
    Route::post('/cart/update/{id}', [FrontendController::class,'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [FrontendController::class,'removeCartItem'])->name('cart.remove');

    // CHECKOUT
    Route::get('/checkout', [FrontendController::class,'checkout'])->name('checkout');

    // ⭐ PLACE ORDER
   Route::post('/place-order', [FrontendController::class,'placeOrder'])->name('orders.place');

    // USER ORDERS PAGE
    Route::get('/orders', [FrontendController::class,'orders'])->name('orders.index');

    Route::view('/profile','profile')->name('profile');
});




Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:admin'])
    ->group(function () {

        Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);

        Route::get('orders',[AdminOrderController::class,'index'])->name('orders.index');
        Route::put('orders/{order}',[AdminOrderController::class,'update'])->name('orders.update');


    Route::post('orders/{order}/status',[AdminOrderController::class,'updateStatus'])->name('orders.status');
});




Route::controller(ForgotPasswordController::class)->group(function () {

    Route::get('forgot-password','showLinkRequestForm')->name('password.request');
    Route::post('forgot-password','sendResetLink')->name('password.email');

    Route::get('reset-password/{token}','showResetForm')->name('password.reset');
    Route::post('reset-password','reset')->name('password.update');
});