<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// Home Page
Route::get('/', function () {
    return view('home');
})->name('home');

// About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Services Page
Route::get('/services', function () {
    return view('services');
})->name('services');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ========= PRODUCT ROUTES (Add + Show List) =========

// Show Add Product Page + Product List
Route::get('/admin-add-product', [ProductController::class, 'index'])
    ->name('admin.add.product');

// Store Product into Database
Route::post('/admin-add-product/store', [ProductController::class, 'store'])
    ->name('products.store');

// =====================================================

// Contact Page
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// LOGIN / REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.check');

// Welcome Page
Route::get('/welcome', function () {
    return view('welcome');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

