<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Accept GET and POST for /man to avoid MethodNotAllowed when the page is reached
Route::match(['get', 'post'], '/man', [App\Http\Controllers\HomeController::class, 'man'])->name('man');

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

// Handle register form submission
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.submit');
