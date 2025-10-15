<?php

use App\Http\Controllers\CreateClientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/clients', CreateClientController::class)->name('clients.create');

//Route::middleware('auth:sanctum')->group(function () {
//    Route::prefix('clients')->group(function () {
//
//    });
//});
