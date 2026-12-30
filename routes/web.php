<?php

use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Storefront home (/) and /store — loaded from SQLite via StoreController
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/store', [StoreController::class, 'index'])->name('store');

// Admin dashboard — redirect straight to the real SQLite products manager
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return redirect()->route('admin.manage.products');
    })->name('admin');

    // Real SQLite CRUD for products & categories
    Route::get('/admin/manage/products', [AdminCatalogController::class, 'products'])->name('admin.manage.products');
    Route::post('/admin/manage/products', [AdminCatalogController::class, 'storeProduct'])->name('admin.manage.products.store');
    Route::put('/admin/manage/products/{product}', [AdminCatalogController::class, 'updateProduct'])->name('admin.manage.products.update');
    Route::delete('/admin/manage/products/{product}', [AdminCatalogController::class, 'destroyProduct'])->name('admin.manage.products.destroy');

    Route::get('/admin/manage/categories', [AdminCatalogController::class, 'categories'])->name('admin.manage.categories');
    Route::post('/admin/manage/categories', [AdminCatalogController::class, 'storeCategory'])->name('admin.manage.categories.store');
    Route::put('/admin/manage/categories/{category}', [AdminCatalogController::class, 'updateCategory'])->name('admin.manage.categories.update');
    Route::delete('/admin/manage/categories/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('admin.manage.categories.destroy');
});

// Breeze redirects here after login/register
Route::get('/dashboard', function () {
    if (Auth::user()?->isAdmin()) {
        return redirect('/admin');
    }

    return redirect('/');
})->middleware('auth')->name('dashboard');

// Friendly alias so /signup opens Breeze's register page
Route::redirect('/signup', '/register');

// Breeze profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze auth routes (login, register, logout, password reset, etc.)
require __DIR__.'/auth.php';
