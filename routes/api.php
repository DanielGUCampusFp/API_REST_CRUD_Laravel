<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Ampliaciones (deben ir antes de /books/{id})
Route::get('/books/search', [BookController::class, 'search']);
Route::get('/books/genre', [BookController::class, 'genre']);
Route::get('/books/available', [BookController::class, 'available']);

// Rutas CRUD
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::post('/books', [BookController::class, 'store']);
Route::put('/books/{id}', [BookController::class, 'update']);
Route::patch('/books/{id}', [BookController::class, 'update']);
Route::delete('/books/{id}', [BookController::class, 'destroy']);