<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HeroSectionController::class, 'home'])->name('home');

Route::get('/admin/hero', [HeroSectionController::class, 'edit'])->name('admin.hero.edit');
Route::post('/admin/hero', [HeroSectionController::class, 'update'])->name('admin.hero.update');

Route::get('/admin/categories', [CategoryController::class, 'edit'])->name('admin.categories.edit');
Route::post('/admin/categories', [CategoryController::class, 'update'])->name('admin.categories.update');

Route::get('/admin/products', [ProductController::class, 'edit'])->name('admin.products.edit');
Route::post('/admin/products', [ProductController::class, 'update'])->name('admin.products.update');
