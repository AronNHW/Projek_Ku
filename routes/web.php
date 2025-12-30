<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\AdminController;

Route::get('/', [GameController::class, 'index'])->name('home');
Route::get('/browse', [GameController::class, 'browse'])->name('browse');
Route::get('/games/{surname}', [GameController::class, 'show'])->name('game.show');
Route::get('/dice', [GameController::class, 'playDice'])->name('dice');
Route::post('/cart/add/{id}', [GameController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [GameController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [GameController::class, 'clearCart'])->name('cart.clear');
Route::post('/game/{id}/rate', [GameController::class, 'storeRating'])->name('game.rate');
Route::get('/checkout', [GameController::class, 'checkoutPage'])->name('checkout.page');
Route::post('/checkout', [GameController::class, 'processCheckout'])->name('checkout.process');
Route::post('/wishlist/toggle/{id}', [GameController::class, 'toggleWishlist'])->name('wishlist.toggle');

// Auth Routes... (no changes needed)

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [AdminController::class, 'create'])->name('create');
    Route::post('/store', [AdminController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [AdminController::class, 'destroy'])->name('destroy');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Google Auth Routes
Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
