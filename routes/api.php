<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController; 
use App\Http\Controllers\Api\TransactionController;

// --- AUTH ---
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']); // Cukup ini saja


// --- PRODUCTS (Public - Bisa diakses Port 8001 tanpa login) ---
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// --- TRANSACTIONS ---
Route::post('/transactions/add', [TransactionController::class, 'addToCart']);
Route::get('/transactions/cart/{user_id}', [TransactionController::class, 'getCart']);
Route::delete('/transactions/remove/{id}', [TransactionController::class, 'removeFromCart']);
Route::post('/transactions/checkout', [TransactionController::class, 'checkout']);

// --- ADMIN AREA (Butuh Token) ---
Route::middleware('api.token')->group( function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});