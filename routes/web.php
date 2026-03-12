<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\CommentController;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/produk/{id}', [KatalogController::class, 'show'])->name('katalog.show');

// Auth Manual
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware Auth
Route::middleware('auth')->group(function () {
    Route::post('/komentar/{product_id}', [CommentController::class, 'store'])->name('komentar.store');
    
    // Khusus Admin
    Route::prefix('admin')->group(function () {
        Route::resource('products', ProductController::class);
    });
});