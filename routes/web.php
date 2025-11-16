<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BooksController;

Route::get('/', [BooksController::class, 'index']); // Show book list
Route::get('/books/add', [BooksController::class, 'create']); // Show add book form
Route::post('/books', [BooksController::class, 'store']); // Add a new book
Route::post('/books/update/{id}', [BooksController::class, 'update']); // Update a book
Route::get('/books/delete/{id}', [BooksController::class, 'destroy']); // Delete a book
Route::get('books/search', [BooksController::class, 'search']); // Search books