<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

// Rutas Públicas
Route::post('/api_login', [AuthController::class, 'login']);
Route::get('/productos_sanchezpharma', [ProductController::class, 'index']);
Route::get('/categorias_sanchezpharma', [ProductController::class, 'categories']);
Route::get('/buscar_productos_sanchezpharma', [ProductController::class, 'search']);

// Rutas Protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/api_logout', [AuthController::class, 'logout']);
    
    // Aquí puedes agregar más rutas protegidas según necesites
});
