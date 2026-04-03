<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('posts');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('post');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PostDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [PostDashboardController::class, 'store'])->name('dashboard.post.store');
    Route::get('dashboard/create', [PostDashboardController::class, 'create'])->name('dashboard.post.create');
    Route::delete('dashboard/{post:slug}', [PostDashboardController::class, 'destroy'])->name('dashboard.post.destroy');
    Route::get('dashboard/{post:slug}/edit', [PostDashboardController::class, 'edit'])->name('dashboard.post.edit');
    Route::patch('dashboard/{post:slug}', [PostDashboardController::class, 'update'])->name('dashboard.post.update');
    Route::get('dashboard/{post:slug}', [PostDashboardController::class, 'show'])->name('dashboard.post.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/upload-avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.upload-avatar');
});

require __DIR__.'/auth.php';
