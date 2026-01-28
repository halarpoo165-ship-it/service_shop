<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Web routes for products view
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Web route for sales/invoice page
Route::get('/sells', [ProductController::class, 'sells'])->name('sells.index');

// API routes for products
Route::prefix('api')->middleware('web')->group(function () {
    // Products
    Route::get('/products', [ProductController::class, 'getAllProducts'])->name('api.products.list');
    Route::post('/products', [ProductController::class, 'storeProduct'])->name('api.products.store');
    Route::get('/products/{id}', [ProductController::class, 'getProduct'])->name('api.products.show');
    Route::put('/products/{id}', [ProductController::class, 'updateProduct'])->name('api.products.update');
    Route::delete('/products/{id}', [ProductController::class, 'deleteProduct'])->name('api.products.destroy');
    
    // Categories
    Route::get('/categories', [ProductController::class, 'getCategories'])->name('api.categories.list');
    Route::post('/categories', [ProductController::class, 'storeCategory'])->name('api.categories.store');
    Route::put('/categories/{id}', [ProductController::class, 'updateCategory'])->name('api.categories.update');
    Route::delete('/categories/{id}', [ProductController::class, 'deleteCategory'])->name('api.categories.destroy');
    
    // Brands
    Route::get('/brands', [ProductController::class, 'getBrands'])->name('api.brands.list');
    Route::post('/brands', [ProductController::class, 'storeBrand'])->name('api.brands.store');
    Route::put('/brands/{id}', [ProductController::class, 'updateBrand'])->name('api.brands.update');
    Route::delete('/brands/{id}', [ProductController::class, 'deleteBrand'])->name('api.brands.destroy');
    
    // Invoices
    Route::post('/sells', [ProductController::class, 'storeInvoice'])->name('api.invoices.store');
});