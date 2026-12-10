<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/student/create', [studentController::class, 'create'])
    ->name('student.create');
    Route::post('/student/store', [studentController::class, 'store'])
    ->name('student.store');