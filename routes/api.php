<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/books', [BookController::class, 'index']);        
    Route::get('/books/{id}', [BookController::class, 'show']);      
    Route::post('/books', [BookController::class, 'store']);         
    Route::patch('/books/{id}', [BookController::class, 'update']);  
    Route::delete('/books/{id}', [BookController::class, 'destroy']); 
});
