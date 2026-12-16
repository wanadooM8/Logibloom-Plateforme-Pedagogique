<?php

use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\NotionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('auth:professeur')->group(function () {
    Route::inertia('/accueil', 'Dashboard')->name('professeur.dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::resource('apprenants', ApprenantController::class);

Route::resource('notions', NotionController::class);

require __DIR__.'/settings.php';
