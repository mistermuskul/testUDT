<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Product Routes
|--------------------------------------------------------------------------
|
| Маршруты для работы с товарами (CRUD операции)
| Все маршруты явно указаны с HTTP методами согласно заданию
|
*/

// GET /products - получение списка товаров
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// POST /products - создание нового товара
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// GET /products/{id} - получение конкретного товара
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// PUT /products/{id} - обновление товара
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// DELETE /products/{id} - удаление товара
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

/*
|--------------------------------------------------------------------------
| API Routes (опционально)
|--------------------------------------------------------------------------
|
| Если нужны API маршруты для фронтенда
|
*/

Route::prefix('api')->group(function () {
    // API маршруты для товаров
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Resource Routes (альтернативный способ)
|--------------------------------------------------------------------------
|
| Альтернативный способ определения маршрутов через resource
| Раскомментировать если нужно использовать resource routes
|
*/

// Route::resource('products', ProductController::class);

/*
|--------------------------------------------------------------------------
| Middleware Groups
|--------------------------------------------------------------------------
|
| Примеры использования middleware для защиты маршрутов
|
*/

// Маршруты с middleware аутентификации
Route::middleware(['auth'])->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

// Маршруты с middleware проверки прав
Route::middleware(['auth', 'can:manage-products'])->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});
