<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Clients\ClientAddFavoriteProductController;
use App\Http\Controllers\Clients\ClientDeleteController;
use App\Http\Controllers\Clients\ClientDetailController;
use App\Http\Controllers\Clients\ClientFavoriteProductController;
use App\Http\Controllers\Clients\ClientUpdateController;
use App\Http\Controllers\Clients\CreateClientController;
use App\Http\Controllers\Products\ProductListController;
use App\Http\Controllers\Products\RemoveFavoriteProductClientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/clients', CreateClientController::class)->name('clients.create');
Route::post('/login', LoginController::class)->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('client')->group(function () {
        Route::get('/me', ClientDetailController::class)->name('clients.detail');
        Route::get('/my-favorite-products', ClientFavoriteProductController::class)->name('clients.my-favorite-products');
        Route::put('/{user}', ClientUpdateController::class)->name('clients.update');
        Route::delete('/', ClientDeleteController::class)->name('clients.delete');
    });
    Route::prefix('products')->group(function () {
        Route::get('/', ProductListController::class)->name('products.list');
        Route::post('add-to-favorite/{productId}', ClientAddFavoriteProductController::class)->name('clients.add-favorite-product');
        Route::delete('remove-from-favorite/{productId}', RemoveFavoriteProductClientController::class)->name('clients.remove-favorite-product');
    });
});
