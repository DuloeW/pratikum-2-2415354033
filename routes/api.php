<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/max-price', [ProductController::class, 'showMaxPrice']);
Route::get('/products/min-stock', [ProductController::class, 'showMinStock']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/filter-stock', [ProductController::class, 'filterByStock']);
Route::get('/products/max-price', [ProductController::class, 'showMaxPrice']);
Route::get('/products/category/{category}', [ProductController::class, 'filterByCategoryAndMinPrice']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/search', [CustomerController::class, 'search']);
Route::get('/customers/city/{city}', [CustomerController::class, 'showByCity']);

Route::get('/transactions', [TransactionController::class, 'index']);
Route::get('/transactions/customer/{name}', [TransactionController::class, 'showByCustomer']);
Route::get('/transactions/summary', [TransactionController::class, 'summary']);

Route::get('/report/{year}/{month}', [ReportController::class, 'show']);

