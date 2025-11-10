<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\KeywordController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [BlogController::class, 'index'])->name('blog.home');
Route::get('/articles/{slug}', [BlogController::class, 'show'])->name('blog.article');
Route::get('/arsip', [BlogController::class, 'archive'])->name('blog.archive');
Route::get('/tentang', [BlogController::class, 'about'])->name('blog.about');
Route::get('/kontak', [BlogController::class, 'contact'])->name('blog.contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::prefix('posts')->name('posts.')->group(function () {
        Route::get('articles', [PostController::class, 'index'])->name('articles.index');
        Route::get('articles/create', [PostController::class, 'create'])->name('articles.create');
        Route::post('articles', [PostController::class, 'store'])->name('articles.store');
        Route::put('articles/{post}', [PostController::class, 'update'])->name('articles.update');
        Route::delete('articles/{post}', [PostController::class, 'destroy'])->name('articles.destroy');
        Route::post('articles/{post}/toggle-featured', [PostController::class, 'toggleFeatured'])->name('articles.toggle-featured');

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('keywords', [KeywordController::class, 'index'])->name('keywords.index');
        Route::post('keywords', [KeywordController::class, 'store'])->name('keywords.store');
        Route::put('keywords/{keyword}', [KeywordController::class, 'update'])->name('keywords.update');
        Route::delete('keywords/{keyword}', [KeywordController::class, 'destroy'])->name('keywords.destroy');

        Route::get('seo', function () {
            return Inertia::render('posts/Seo');
        })->name('seo');
    });

   Route::get('logs', [LogController::class, 'index'])->name('logs.activity');
   Route::get('users', [UsersController::class, 'index'])->name('users.index');

});

require __DIR__.'/settings.php';
