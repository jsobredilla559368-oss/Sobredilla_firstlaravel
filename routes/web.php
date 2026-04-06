<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/products',[ProductController::class, 'index']);
Route::post('/products',[ProductController::class, 'store']);
Route::post('/products/categories',[ProductController::class, 'storeCategory']);
Route::get('/products/{id}/edit',[ProductController::class, 'edit']);
Route::put('/products/{id}',[ProductController::class, 'update']);
Route::patch('/products/{id}/update-category',[ProductController::class, 'updateCategory']);
Route::delete('/products/{id}',[ProductController::class, 'destroy']);

Route::get('/categories',[CategoryController::class, 'index']);
Route::post('/categories',[CategoryController::class, 'store']);
Route::get('/categories/{id}/edit',[CategoryController::class, 'edit']);
Route::put('/categories/{id}',[CategoryController::class, 'update']);
Route::delete('/categories/{id}',[CategoryController::class, 'destroy']);