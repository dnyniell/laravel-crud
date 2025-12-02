<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'] );

// Route List Books
Route::get('/book', [BookController::class, 'index'])->name('book.index');

// Create Book Route
Route::post('/book', [BookController::class, 'store'])->name('book.store');

// Edit Book Route
Route::get('/book/edit/{id}', [BookController::class, 'edit'])->name('book.edit');

// Update Book
Route::put('/book/edit/{id}', [BookController::class, 'update'])->name('book.update');

// Delete Book
Route::delete('/book/deleteBook/{id}', [BookController::class, 'destroy'])->name('book.delete');