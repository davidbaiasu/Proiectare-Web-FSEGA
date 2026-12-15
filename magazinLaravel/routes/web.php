<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\CartController;

// ===== ADMIN =====
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== MAGAZIN  =====
Route::get('/', [ShopController::class, 'categories'])->name('user.shop.categories');
Route::get('/category/{id}', [ShopController::class, 'category'])->name('user.shop.category');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('user.shop.product');


Route::middleware('guest')->group(function () {
    Route::get('/user/register', [ClientAuthController::class, 'showRegister'])->name('user.register');
    Route::post('/user/register', [ClientAuthController::class, 'register'])->name('user.register.store');
    Route::get('/user/login', [ClientAuthController::class, 'showLogin'])->name('user.login');
    Route::post('/user/login', [ClientAuthController::class, 'login'])->name('user.login.store');
});


Route::middleware('auth')->group(function () {
    Route::post('/user/logout', [ClientAuthController::class, 'logout'])->name('user.logout');

    // ===== COS CUMPARATURI =====
    Route::get('/cart', [CartController::class, 'index'])->name('user.cart.index');
    Route::post('/cart', [CartController::class, 'add'])->name('user.cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('user.cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('user.cart.clear');
});