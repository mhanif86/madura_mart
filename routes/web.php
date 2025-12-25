<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::middleware(['auth'])->group(function () {
        Route::resource('categories', \App\Http\Controllers\CategoryController::class);
        Route::resource('umkms', \App\Http\Controllers\UmkmController::class);
        Route::resource('products', \App\Http\Controllers\ProductController::class)->except(['show']);
    });

    Route::get('/owner/dashboard', function () {
        if (auth()->user()->role !== 'owner') abort(403);
        return view('owner.dashboard');
    })->name('owner.dashboard');

    Route::get('/owner/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('owner.profile.edit');
    Route::put('/owner/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('owner.profile.update');
});

// Move wildcard route to the bottom so it doesn't intercept /products/create
Route::get('/products/{product}', [PublicController::class, 'show'])->name('products.show');
