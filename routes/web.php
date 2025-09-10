<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductAiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductAiController::class, 'index']);
Route::post('/products/{product}/generate-description', [ProductAiController::class, 'generate'])->name('products.generate');
Route::get('/products/generate-full-product', [ProductAiController::class, 'generateFullProduct'])->name('products.generate-full-product');
