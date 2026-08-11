<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman publik
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Halaman admin
Route::get('/admin', [PostController::class, 'adminIndex'])->name('admin.index');

Route::resource('/admin/posts', PostController::class)
    ->except(['index', 'show']);

Route::get('/admin/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/admin/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');
