<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Xác thực bằng Sanctum + abilities
Route::middleware('auth:sanctum', 'abilities:view-profile')->get('/user', [AuthController::class, 'me']);

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Các route yêu cầu đã đăng nhập và có abilities
    Route::middleware(['auth:sanctum', 'abilities:view-profile'])->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
    });
});

// API resource routes
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\AttributeController;
use App\Http\Controllers\Api\AttributeValueController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CartController;

Route::apiResource('categories', CategoryController::class);
Route::apiResource('tags', TagController::class);
Route::apiResource('media', MediaController::class);
Route::apiResource('attributes', AttributeController::class);
// Admin API routes
use App\Http\Controllers\Api\Admin\AttributeController as AdminAttributeController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\TagController as AdminTagController;
use App\Http\Controllers\Api\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Api\Admin\AttributeValueController as AdminAttributeValueController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\ProductImageController as AdminProductImageController;
use App\Http\Controllers\Api\Admin\ProductVariantController as AdminProductVariantController;
use App\Http\Controllers\Api\Admin\PostController as AdminPostController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\CartController as AdminCartController;

Route::prefix('admin')->group(function () {
    Route::apiResource('attributes', AdminAttributeController::class);
    Route::apiResource('categories', AdminCategoryController::class);
    Route::apiResource('tags', AdminTagController::class);
    Route::apiResource('media', AdminMediaController::class);
    Route::apiResource('attribute-values', AdminAttributeValueController::class);
    Route::apiResource('products', AdminProductController::class);
    Route::apiResource('product-images', AdminProductImageController::class);
    Route::apiResource('product-variants', AdminProductVariantController::class);
    Route::apiResource('posts', AdminPostController::class);
    Route::apiResource('orders', AdminOrderController::class);
    Route::apiResource('carts', AdminCartController::class);
});
Route::apiResource('attribute-values', AttributeValueController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('product-images', ProductImageController::class);
Route::apiResource('product-variants', ProductVariantController::class);
Route::apiResource('posts', PostController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('carts', CartController::class);
