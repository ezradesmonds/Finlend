<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KreditController;

Route::get('/', [KreditController::class, 'form']);
Route::post('/hitung', [KreditController::class, 'hitung'])->name('kredit.hitung');
