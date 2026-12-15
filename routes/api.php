<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // ROLE MANAGEMENT
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view');
    Route::get('/role/{id}', [RoleController::class, 'show'])->middleware('permission:roles.view');
    Route::post('/role', [RoleController::class, 'store'])->middleware('permission:roles.create');
    Route::put('/role/{id}', [RoleController::class, 'update'])->middleware('permission:roles.update');
    Route::delete('/role/{id}', [RoleController::class, 'delete'])->middleware('permission:roles.delete');

    // USER MANAGEMENT
    Route::post('/user', [UserController::class, 'store'])->middleware('permission:users.create');
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view');
    Route::get('/user/{id}', [UserController::class, 'show'])->middleware('permission:users.view');
    Route::put('/user/{id}', [UserController::class, 'update'])->middleware('permission:users.update');
    Route::delete('/user/{id}', [UserController::class, 'delete'])->middleware('permission:users.delete');

    // CATEGORY MANAGEMENT
    Route::post('/category', [CategoryController::class, 'store'])->middleware('permission:categories.create');
    Route::get('/categories', [CategoryController::class, 'index'])->middleware('permission:categories.view');
    Route::get('/category/{id}', [CategoryController::class, 'show'])->middleware('permission:categories.view');
    Route::put('/category/{id}', [CategoryController::class, 'update'])->middleware('permission:categories.update');
    Route::delete('/category/{id}', [CategoryController::class, 'delete'])->middleware('permission:categories.delete');

    // PRODUCT MANAGEMENT
    Route::post('/product', [ProductController::class, 'store'])->middleware('permission:products.create');
    Route::get('/products', [ProductController::class, 'index'])->middleware('permission:products.view');
    Route::get('/product/{id}', [ProductController::class, 'show'])->middleware('permission:products.view');
    Route::put('/product/{id}', [ProductController::class, 'update'])->middleware('permission:products.update');
    Route::delete('/product/{id}', [ProductController::class, 'delete'])->middleware('permission:products.delete');

    // CART MANAGEMENT
    Route::post('/cart', [CartController::class, 'store'])->middleware('permission:cart.create');  // ADD PRODUCT TO CART
    Route::get('/carts', [CartController::class, 'index'])->middleware('permission:cart.view');  // VIEW CUSTOMER CART
    Route::patch('/cart/{itemId}', [CartController::class, 'update'])->middleware('permission:cart.update'); // UPDATE CART ITEM QUANTITY
    Route::delete('/cart/{itemId}', [CartController::class, 'delete'])->middleware('permission:cart.delete'); // DELETE ONE CART ITEM
    Route::delete('/cart', [CartController::class, 'clear'])->middleware('permission:cart.delete');  // CLEAR ENTIRE CART


    // ORDER MANAGEMENT
    Route::post('/order', [OrderController::class, 'store'])->middleware('permission:orders.create');
    Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view');
    Route::get('/order/{id}', [OrderController::class, 'show'])->middleware('permission:orders.view,orders.view_own');


    // PAYMENT MANAGEMENT
    Route::get('/payments', [PaymentController::class, 'index'])->middleware('permission:payments.view');
    Route::get('/payment/{id}', [PaymentController::class, 'show'])->middleware('permission:payments.view_own');

});

