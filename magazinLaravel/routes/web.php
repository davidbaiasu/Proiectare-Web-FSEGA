<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;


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


Route::name('user.')->group(function () {
    Route::get('/', [ShopController::class, 'categories'])->name('shop.categories');
    Route::get('/category/{id}', [ShopController::class, 'category'])->name('shop.category');
    Route::get('/product/{id}', [ShopController::class, 'show'])->name('shop.product');
});