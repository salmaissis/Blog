<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', fn() => redirect('/articles'));

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class);
    Route::get('/articles/{id}/remove', [ArticleController::class, 'remove'])->name('articles.remove');
    Route::delete('/articles/{id}/delete', [ArticleController::class, 'delete'])->name('articles.delete');
    Route::post('articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
});
require __DIR__.'/auth.php';
