<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('auth:professeur')->group(function () {
    Route::inertia('/accueil', 'Dashboard')->name('professeur.dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::resource('apprenants', \App\Http\Controllers\ApprenantController::class);

require __DIR__.'/settings.php';
