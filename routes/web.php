<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes — Product Inventory Manager
|--------------------------------------------------------------------------
*/

// Redirect root to products
Route::get('/', fn () => redirect()->route('products.index'));

Route::prefix('products')->name('products.')->group(function () {

    // Main page (form + table)
    Route::get('/',       [ProductController::class, 'index'])->name('index');

    // AJAX partial — table HTML only
    Route::get('/table',  [ProductController::class, 'table'])->name('table');

    // CRUD — AJAX, JSON responses
    Route::post('/',       [ProductController::class, 'store'])->name('store');
    Route::put('/{id}',    [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
});
