<?php

use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\BookCatalogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookCatalogController::class, 'index'])->name('catalog.index');
Route::get('/books', [BookCatalogController::class, 'index'])->name('books.index');
Route::post('/ai/chat', [AiAssistantController::class, 'chat'])
    ->middleware('throttle:30,1')
    ->name('ai.chat');

Route::get('/dashboard', [BookCatalogController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/books/create', [BookCatalogController::class, 'createBook'])->name('books.create');
    Route::get('/my-books', [BookCatalogController::class, 'myBooks'])->name('books.my');
    Route::get('/transactions', [BookCatalogController::class, 'transactions'])->name('transactions.index');
    Route::post('/books', [BookCatalogController::class, 'storeBook'])->name('books.store');
    Route::post('/books/{book}/requests', [BookCatalogController::class, 'storeRequest'])->name('books.requests.store');
    Route::patch('/book-transactions/{bookTransaction}/status', [BookCatalogController::class, 'updateStatus'])
        ->name('book-transactions.status.update');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{user}', [ChatController::class, 'store'])->name('chat.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/books/{book}', [BookCatalogController::class, 'show'])->name('books.show');

require __DIR__.'/auth.php';