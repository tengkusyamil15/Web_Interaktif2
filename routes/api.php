<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

// 1. Endpoint sederhana untuk memastikan REST API berjalan
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. Endpoint REST API Produk (Tabel products - Model Product)
Route::apiResource('products', ProductApiController::class)
    ->names('api.products');

// 3. Endpoint REST API Kategori Produk (Tabel category_product - Model CategoryProduct)
Route::apiResource('categories', CategoryApiController::class)
    ->names('api.categories');
