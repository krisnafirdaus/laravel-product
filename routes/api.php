<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    
    // Product Routes (Resource)
    Route::apiResource('products', ProductController::class);
    
    // Category Routes
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{id}', [CategoryController::class, 'show']);
    
    // Order Routes
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{id}/status', [OrderController::class, 'status']);
    
    // Info Route
    Route::get('/', function () {
        return response()->json([
            'name' => 'Toko Online API',
            'version' => '1.0.0',
            'endpoints' => [
                'GET /api/v1/products' => 'List semua produk',
                'GET /api/v1/products/{id}' => 'Detail produk',
                'POST /api/v1/products' => 'Tambah produk baru',
                'PUT /api/v1/products/{id}' => 'Update produk',
                'DELETE /api/v1/products/{id}' => 'Hapus produk',
                'GET /api/v1/categories' => 'List kategori',
                'POST /api/v1/orders' => 'Buat order baru',
                'GET /api/v1/orders/{id}/status' => 'Cek status order'
            ]
        ]);
    });
});
