<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/user', [AuthController::class, 'profile']);
    
    // Foods (Menu)
    Route::post('/foods', [FoodController::class, 'store']);
    Route::get('/foods', [FoodController::class, 'index']);
    
    // Orders
    // Siguraduhin na ang OrderController ay may 'use App\Models\Order;' sa taas
    Route::post('/orders', [OrderController::class, 'store']); 
    Route::get('/orders', [OrderController::class, 'index']);  
});