<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Cart\CartController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('pages.main.index');
})->name('home');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/list', [ProductController::class, 'list'])->name('list');
    Route::get('/categories', [ProductController::class, 'categories'])->name('categories');
});

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::put('/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/{id}', [CartController::class, 'remove'])->name('remove');
    Route::get('/summary', [CartController::class, 'summary'])->name('summary');
});

// Checkout Routes
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::post('/process', [CheckoutController::class, 'checkout'])->name('process');
    Route::get('/status', [CheckoutController::class, 'status'])->name('status');
    Route::get('/check-status', [CheckoutController::class, 'checkStatus'])->name('check-status');
    Route::get('/finish', [CheckoutController::class, 'finish'])->name('finish');
    Route::get('/unfinish', [CheckoutController::class, 'unfinish'])->name('unfinish');
    Route::get('/error', [CheckoutController::class, 'error'])->name('error');
    Route::get('/success', [CheckoutController::class, 'success'])->name('success');

    // Webhook route - Midtrans will POST to this URL
    // IMPORTANT: Disable CSRF for this route since it's called by Midtrans server
    Route::post('/webhook', [CheckoutController::class, 'webhook'])->name('webhook')->withoutMiddleware(['web']);
});
