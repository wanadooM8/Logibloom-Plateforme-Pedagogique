<?php

use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('auth:professeur')->group(function () {
    Route::inertia('/accueil', 'Dashboard')->name('professeur.dashboard');
    Route::resource('seances', SeanceController::class);
    Route::inertia('/plus', 'Plus')->name('professeur.plus');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::resource('apprenants', ApprenantController::class);

require __DIR__.'/settings.php';
