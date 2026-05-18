<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index']);
Route::get('/articles', [\App\Http\Controllers\ArticleController::class, 'list']);
Route::get('/articles/create', [\App\Http\Controllers\ArticleController::class, 'create']);
Route::post('/articles/create', [\App\Http\Controllers\ArticleController::class, 'create']);

Route::controller(ProductController::class)->prefix('products')->group(function () {
    Route::get('/', 'index')->name('products');
    Route::get('/create', 'create')->name('products.create');
    Route::get('/edit/{id}', 'edit')->name('products.edit');
    Route::post('/store', 'store')->name('products.store');
    Route::post('/update/{id}', 'update')->name('products.update');
    Route::get('/show/{id}', 'show')->name('products.show');
});
