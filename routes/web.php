<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',ProductController::class.'@index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/product/products',ProductController::class.'@show');
    Route::get('/product/create', ProductController::class.'@create');
    Route::post('/product/store', ProductController::class.'@store');
    Route::delete('/product/{product}', ProductController::class.'@destroy')->name('product.destroy');
    Route::post('/product/{product}', ProductController::class.'@edit')->name('product.update');
    Route::patch('/product/{product}', ProductController::class.'@update')->name('product.update');
    
    Route::get('/category/categories',CategoryController::class.'@index');
    Route::get('/category/create', CategoryController::class.'@create');
    Route::post('/category/store', CategoryController::class.'@store');
    Route::delete('/category/{category}', CategoryController::class.'@destroy')->name('category.destroy');
    Route::post('/category/{category}', CategoryController::class.'@edit')->name('category.update');
    Route::patch('/category/{category}', action: CategoryController::class.'@update')->name('category.update');
});

// Route::get('/route',Conroller::class.'@method')


require __DIR__.'/auth.php';
