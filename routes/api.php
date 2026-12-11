<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\MenuController;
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

Route::post('/utilisateurs', [UtilisateurController::class ,'store']);
Route::get('/utilisateurs', [UtilisateurController::class ,'index']);
Route::get('/utilisateurs/{id}', [UtilisateurController::class ,'show']);
Route::put('/utilisateurs/{id}', [UtilisateurController::class ,'update']);
Route::delete('/utilisateurs/{id}', [UtilisateurController::class ,'destroy']);

Route::post('/commande', [CommandeController::class ,'store']);
Route::get('//commande', [CommandeController::class ,'index']);
Route::get('//commande/{id}', [CommandeController::class ,'show']);
Route::put('//commande/{id}', [CommandeController::class ,'update']);
Route::delete('//commande/{id}', [CommandeController::class ,'destroy']);

Route::post('/paiement', [PaiementController::class ,'store']);
Route::get('//paiement', [PaiementController::class ,'index']);
Route::get('//paiement/{id}', [PaiementController::class ,'show']);
Route::put('//paiement/{id}', [PaiementController::class ,'update']);
Route::delete('//paiement/{id}', [PaiementController::class ,'destroy']);

Route::post('/menu', [MenuController::class ,'store']);
Route::get('/menu', [MenuController::class ,'index']);
Route::get('/menu/{id}', [MenuController::class ,'show']);
Route::put('/menu/{id}', [MenuController::class ,'update']);
Route::delete('/menu/{id}', [MenuController::class ,'destroy']);