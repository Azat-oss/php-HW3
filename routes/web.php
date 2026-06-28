<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BrandController;
Route::resource('admin/brands', BrandController::class)->names('admin.brands');
Route::redirect('/', '/brands'); 
// Страница брендов
Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('categories', CategoryController::class);

Route::resource('products', ProductController::class);


Route::resource('brands', BrandController::class)->names([
    'index' => 'admin.brands.index',
    'create' => 'admin.brands.create',
    'store' => 'admin.brands.store',
    'edit' => 'admin.brands.edit',
    'update' => 'admin.brands.update',
    'destroy' => 'admin.brands.destroy',
]);