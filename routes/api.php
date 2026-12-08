<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



//register and login
Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);

//logout
Route::middleware('auth:sanctum')->group(function(){
    //logout
    Route::post('logout',[AuthController::class,'logout']);

    //cart
    Route::post('carts',[CartController::class,'store']);
    Route::get('carts',[CartController::class,'index']);
    Route::patch('carts/{cart}',[CartController::class,'update']);
    Route::delete('carts/{cart}',[CartController::class,'destroy']);
    Route::post('checkout',[CheckoutController::class,'checkout']);

    //orders
    Route::get('orders',[OrderController::class,'index']);
    Route::get('orders/{order}',[OrderController::class,'show']);
});


// Categories
Route::get('categories',[CategoryController::class,'index']);
Route::get('categories/{category}',[CategoryController::class,'show']);

//Products
Route::get('products',[ProductController::class,'index']);
Route::get('products/{product}',[ProductController::class,'show']);

//authenticated admin only
Route::middleware(['auth:sanctum','admin'])->group(function(){
    Route::post('admin/register',[AdminController::class,'register']);

    // Categories 
    Route::post('categories',[CategoryController::class,'store']);
    Route::put('categories/{category}',[CategoryController::class,'update']);
    Route::delete('categories/{category}',[CategoryController::class,'destroy']);

    //Products
    Route::post('products',[ProductController::class,'store']);
    Route::patch('products/{product}',[ProductController::class,'update']);
    Route::delete('products/{product}',[ProductController::class,'destroy']);

    //Orders
    Route::get('admin/orders',[AdminOrderController::class,'index']);
    Route::get('admin/orders/{order}',[AdminOrderController::class,'show']);
    Route::patch('admin/orders/{order}',[AdminOrderController::class,'updateStatus']);

});