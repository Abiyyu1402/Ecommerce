<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Accept GET and POST for /man to avoid MethodNotAllowed when the page is reached
Route::match(['get', 'post'], '/man', [App\Http\Controllers\HomeController::class, 'man'])->name('man');


// Women page route
Route::get('/women', [App\Http\Controllers\HomeController::class, 'women'])->name('women');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', function() {
    return view('auth.forgot-password');
})->name('password.request');
Route::get('/register', function() {
    return view('auth.register');
})->name('register');

// Checkout page route
Route::get('/checkout/{id}', [App\Http\Controllers\HomeController::class, 'checkout'])->name('checkout');
// Process checkout (form submit from cart)
Route::post('/checkout/process', [App\Http\Controllers\HomeController::class, 'processCheckout'])->name('checkout.process');

// Invoice page (show last order stored in session)
Route::get('/invoice', [App\Http\Controllers\HomeController::class, 'invoice'])->name('invoice');
// Cart page route
Route::get('/cart', [App\Http\Controllers\HomeController::class, 'cart'])->name('cart');

// Product detail route
Route::get('/product/{id}', [App\Http\Controllers\HomeController::class, 'product'])->name('product.show');

// Add to cart route
Route::post('/cart/add', [App\Http\Controllers\HomeController::class, 'addToCart'])->name('cart.add');

// Remove from cart route
Route::delete('/cart/remove/{key}', [App\Http\Controllers\HomeController::class, 'removeFromCart'])->name('cart.remove');

// Handle register form submission
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.submit');
