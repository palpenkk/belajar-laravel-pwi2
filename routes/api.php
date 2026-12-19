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

Route::apiResource('products', ProductApiController::class);
Route::apiResource('categories', CategoryApiController::class);