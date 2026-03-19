<?php

use App\Http\Controllers\KontenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.app');
});

Route::get('/bmi', [KontenController::class, 'bmi'])->name('bmi');
Route::get('/kolesterol', [KontenController::class, 'kolesterol'])->name('kolesterol');
Route::get('/kebair', [KontenController::class, 'kebair'])->name('kebair');
Route::get('/tekdarah', [KontenController::class, 'tekdarah'])->name('tekdarah');
Route::get('/kolesterol', [KontenController::class, 'kolesterol'])->name('kolesterol');