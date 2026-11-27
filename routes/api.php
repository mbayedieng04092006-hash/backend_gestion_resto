<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/products', [ProductController::class ,'store']);
Route::get('/products', [ProductController::class ,'index']);
Route::get('/products/{id}', [ProductController::class ,'show']);
Route::put('/products/{id}', [ProductController::class ,'update']);
Route::delete('/products/{id}', [ProductController::class ,'destroy']);

Route::post('/clients', [ClientsController::class ,'store']);
Route::get('/clients', [ClientsController::class ,'index']);
Route::get('/clients/{id}', [ClientsController::class ,'show']);
Route::put('/clients/{id}', [ClientsController::class ,'update']);
Route::delete('/clients/{id}', [ClientsController::class ,'destroy']);