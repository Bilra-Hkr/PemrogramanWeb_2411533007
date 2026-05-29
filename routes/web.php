<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return "Hello World";
});

// Route::get('/', [StudentController::class, 'index']);


// Route::get('/hitungLingkaran', [StudentController::class, 'lingkaran']);

// Route::get('/products', [ProductController::class, 'index']);
// Route::resource('products', ProductController::class);
Route::get('/products', function() {
    return view('products');
});

Route::get('/products', function() {
    $products = [
        'laptop',
        'Mouse',
        'Keyboard'
    ];

    return view('products', compact('products'));
});
