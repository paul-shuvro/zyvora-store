<?php

use App\Http\Controllers\HeroSectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HeroSectionController::class, 'home'])->name('home');

Route::get('/admin/hero', [HeroSectionController::class, 'edit'])->name('admin.hero.edit');
Route::post('/admin/hero', [HeroSectionController::class, 'update'])->name('admin.hero.update');
