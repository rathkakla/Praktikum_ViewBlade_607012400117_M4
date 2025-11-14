<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [MahasiswaController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


