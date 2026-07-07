<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProdukApiController;

// Endpoint publik (tidak perlu login)
Route::post('/login', [AuthApiController::class, 'login']);

// Endpoint privat (wajib login membawa token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // API Produk
    Route::get('/produk', [ProdukApiController::class, 'index']);
    
});