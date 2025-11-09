<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/products');
});


Route::resource('products', ProductController::class);
Route::resource('stocks', StockController::class);