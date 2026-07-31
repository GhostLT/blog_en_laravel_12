<?php

use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Blog público
|--------------------------------------------------------------------------
*/
Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/articulos', [BlogController::class, 'index'])->name('posts.index');
Route::get('/articulos/{slug}', [BlogController::class, 'show'])->name('posts.show');
Route::get('/marcas/{slug}', [BlogController::class, 'brand'])->name('brands.show');
Route::get('/nosotros', [BlogController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel de administración (publicaciones)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('posts', AdminPostController::class)->except(['show']);

        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('brands', [AdminBrandController::class, 'index'])->name('brands.index');
        Route::post('brands', [AdminBrandController::class, 'store'])->name('brands.store');
        Route::put('brands/{brand}', [AdminBrandController::class, 'update'])->name('brands.update');
        Route::delete('brands/{brand}', [AdminBrandController::class, 'destroy'])->name('brands.destroy');
    });
