<?php

use App\Http\Controllers\ScreeningController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ScreeningController::class, 'index'])->name('screening.index');
Route::post('/screening', [ScreeningController::class, 'store'])->name('screening.store');
Route::get('/screening/{screening}/results', [ScreeningController::class, 'results'])->name('screening.results');
Route::get('/database', [ScreeningController::class, 'database'])->name('screening.database');
