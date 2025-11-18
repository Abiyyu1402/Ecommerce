<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Accept GET and POST for /man to avoid MethodNotAllowed when the page is reached
Route::match(['get', 'post'], '/man', [App\Http\Controllers\HomeController::class, 'man'])->name('man');

// Women page route
Route::get('/women', [App\Http\Controllers\HomeController::class, 'women'])->name('women');

// Kids page route
Route::get('/kids', [App\Http\Controllers\HomeController::class, 'kids'])->name('kids');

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

// Customer Routes (Protected by auth)
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [CustomerController::class, 'orderHistory'])->name('customer.orders');
    Route::get('/my-orders/{order}', [CustomerController::class, 'orderDetail'])->name('customer.order.detail');
});

// Admin Routes
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Products
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('admin.orders.delete');
    
    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{user}/make-admin', [AdminController::class, 'makeAdmin'])->name('admin.users.make-admin');
    Route::post('/users/{user}/remove-admin', [AdminController::class, 'removeAdmin'])->name('admin.users.remove-admin');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});
