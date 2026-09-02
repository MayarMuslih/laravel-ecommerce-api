<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::apiResource('user', UserController::class);

// User
Route::post('register/admin', [UserController::class, 'registerAdmin']);
Route::post('register/user', [UserController::class, 'registerUser']);

Route::post('login/user', [UserController::class, 'login']);
Route::post('login/admin', [UserController::class, 'login']);

Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::get('profile', [UserController::class, 'profile'])->middleware('auth:sanctum');
Route::put('edit_profile/{user}', [UserController::class, 'edit'])->middleware('auth:sanctum');


//Shop
route::apiResource('shop', ShopController::class);
Route::post('/shops/store', [ShopController::class, 'store'])->middleware('auth:sanctum');
Route::get('/shops/search', [ShopController::class, 'search']);
Route::apiResource('shop', ShopController::class)->middleware('auth:sanctum');


// Product
Route::apiResource('product', ProductController::class);
Route::get('/products/search', [ProductController::class, 'search']);
Route::post('/products/store', [ProductController::class, 'store'])->middleware('auth:sanctum');
Route::get('/products/productsInShop', [ProductController::class, 'productsInShop']);
Route::apiResource('product', ProductController::class)->middleware('auth:sanctum');


// Order
route::apiResource('order', OrderController::class);
Route::post('/order', [OrderController::class, 'store'])->middleware('auth:sanctum');
Route::get('/orders', [OrderController::class, 'index'])->middleware('auth:sanctum');
Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('auth:sanctum');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware('auth:sanctum');

Route::put('/orders/{id}/state', [OrderController::class, 'updateStatus'])->middleware('auth:sanctum');


// Favorite
Route::apiResource('favorite', FavoriteController::class)->middleware('auth:sanctum');
Route::post('/favorites', [FavoriteController::class, 'addToFavorites'])->middleware('auth:sanctum');
Route::delete('/favorites', [FavoriteController::class, 'removeFromFavorites'])->middleware('auth:sanctum');;
