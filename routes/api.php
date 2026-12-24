<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Models\Products;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/orders', [OrderController::class, 'store']);

Route::get('/order', fn () => view('order', [
    'products' => Products::orderBy('name')->get(),
]));

Route::get('/products/low-stock', [ProductController::class, 'lowStock']);

Route::get('/orders/history', [OrderController::class, 'history']);