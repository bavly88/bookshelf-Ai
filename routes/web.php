<?php

use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookCommentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookLikeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

// Pagine pubbliche
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');

// Solo per chi NON e' loggato
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');   // il nome "login" serve al middleware auth
    Route::post('/login', [AuthController::class, 'login']);
});

// Solo per chi e' loggato
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profilo utente loggato
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Like e commenti sui libri (propri e di altri utenti)
    Route::post('/books/{book}/like', [BookLikeController::class, 'toggle'])->name('books.like');
    Route::post('/books/{book}/comments', [BookCommentController::class, 'store'])->name('books.comments.store');
    Route::delete('/comments/{comment}', [BookCommentController::class, 'destroy'])->name('comments.destroy');

    // Assistente AI Bookshelf
    Route::post('/ai/assistant', AiAssistantController::class)
        ->middleware('throttle:30,1')
        ->name('ai.assistant');

    // Le 5 rotte del resource che modificano dati: create, store, edit, update, destroy
    Route::resource('books', BookController::class)
        ->except(['index', 'show'])
        ->middlewareFor(['create', 'store'], 'notte');

    // Rotte di scrittura autori (create, store, edit, update, destroy)
    Route::resource('authors', AuthorController::class)
        ->except(['index', 'show']);
});

// Dichiarate DOPO /create, altrimenti "create" verrebbe letto come {book} o {author}
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/authors/{author}', [AuthorController::class, 'show'])->name('authors.show');