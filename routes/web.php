<?php

use App\Http\Controllers\ProvaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProvaController::class, 'home'])->name('home');
Route::get('/prova', [ProvaController::class, 'provaFunction'])->name('prova');
Route::post('/prova', [ProvaController::class, 'provaData'])->name('provaData');
Route::get('/about', [ProvaController::class, 'about'])->name('about');
Route::get('/esempio', [ProvaController::class, 'esempio'])->name('esempio');
