<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

Route::get('/products', [ProductApiController::class, 'index'])->name('api.products.index');
Route::get('/products/{id}', [ProductApiController::class, 'show'])->name('api.products.show');

Route::get('/categories', [CategoryApiController::class, 'index'])->name('api.categories.index');
Route::get('/categories/{id}', [CategoryApiController::class, 'show'])->name('api.categories.show');