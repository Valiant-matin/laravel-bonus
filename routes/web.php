<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TelegramAuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



// Основные роуты вашего приложения
Route::post('/telegram/auth', [TelegramAuthController::class, 'login']);
Route::get('/telegram/app', function () { return view('telegram'); });

Route::get('/account/activities/ajax', [UserController::class, 'getActivitiesHistory'])->name('account.activities');
Route::get('/account/achievements/ajax', [UserController::class, 'getAchievementsHistory'])->name('account.achievements');
Route::post('/products/buy-confirm', [ProductController::class, 'buy'])->name('products.buy.confirm');
Route::get('/success', [OrderController::class, 'success']);

Route::middleware(['signed.auth'])->group(function () {
    Route::get('/', [UserController::class, 'telegramIndex'])->name('home');
    Route::get('/account', [UserController::class, 'account'])->name('account');
    Route::get('/account/activities', [UserController::class, 'getActivitiesHistory'])->name('account.activities');
    Route::get('/account/achievements', [UserController::class, 'getAchievementsHistory'])->name('account.achievements');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');

    // Роуты для продуктов
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/buy', [ProductController::class, 'buyProduct'])->name('products.buy');
});

