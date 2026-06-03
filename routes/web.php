<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::get('/latihan', [StudentController::class, 'latihan']);

Route::resource('students', StudentController::class);