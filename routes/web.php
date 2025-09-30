<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

Route::controller(PostController::class)->group(function () {
    Route::get('/', 'index')->name('post.index');
    Route::get('/posts/search', 'search')->name('post.search');
    Route::get('/posts/{id}', 'show')->name('post.show');
    Route::get('/authors/posts/create', 'create')->middleware('auth')->name('post.create');
    Route::post('/authors/posts/create', 'store')->middleware('auth')->name('post.store');
    Route::get('/authors/posts/edit/{id}', 'edit')->middleware('auth')->name('post.edit');
    Route::patch('/authors/posts/edit/{id}', 'update')->middleware('auth')->name('post.update');
    Route::delete('/authors/posts/delete/{id}', 'destroy')->middleware('auth')->name('post.destroy');
});

Route::get('/about', [AuthorController::class, 'about'])->name('about');

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index')->name('category.index');
    Route::get('/categories/{id}', 'show')->name('category.show');
    Route::get('/authors/categories/create', 'create')->middleware('auth')->name('category.create');
    Route::post('/authors/categories/create', 'store')->middleware('auth')->name('category.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/authors', [AuthorController::class, 'index'])->name('dashboard');
    Route::get('/authors/profiles', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/authors/profiles', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/authors/profiles', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
