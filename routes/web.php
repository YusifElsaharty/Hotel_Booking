<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controller\AuthController;

Route::view('/register', 'auth.register');
Route::view('/login', 'auth.register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);






