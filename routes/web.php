<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HealthAssistantController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    $navCategories = \App\Models\Category::all();
    return view('welcome', compact('navCategories'));
});

Route::get('/profil-kreator', function () {
    return view('creator');
})->name('creator.profile');

// Products Routes
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/kategori/{category:slug}', [ProductController::class, 'byCategory'])->name('products.byCategory');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Health Assistant Routes
Route::get('/asisten-kesehatan', [HealthAssistantController::class, 'index'])->name('health-assistant.index');
Route::post('/api/asisten-konsultasi', [HealthAssistantController::class, 'consult'])->name('health-assistant.consult');

// Dashboard (Auth Required)
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Products Admin CRUD
    Route::get('/admin/produk', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/produk/tambah', [ProductController::class, 'create'])->name('products.create');
    Route::post('/admin/produk', [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/produk/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::patch('/admin/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/admin/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Categories Admin CRUD
    Route::get('/admin/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/admin/kategori/tambah', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/admin/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/admin/kategori/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::patch('/admin/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/admin/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

require __DIR__.'/auth.php';
