<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// BOOKS
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::post('/books/store', [BookController::class, 'store'])->name('books.store');
Route::post('/books/update/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])->name('books.delete');

// GENRE
Route::get('/genre', [GenreController::class, 'index'])->name('genre.index');
Route::post('/genre/store', [GenreController::class, 'store']);
Route::post('/genre/update/{id}', [GenreController::class, 'update']);
Route::delete('/genre/delete/{id}', [GenreController::class, 'destroy']);

//Author
Route::get('/author', [AuthorController::class, 'index'])->name('author.index');
Route::post('/author/store', [AuthorController::class, 'store']);
Route::post('/author/update/{id}', [AuthorController::class, 'update']);
Route::delete('/author/delete/{id}', [AuthorController::class, 'destroy']);
