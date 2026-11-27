<?php

use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth:sanctum')->get('/user' ,function (Request $request) {
return $request->user();
});

