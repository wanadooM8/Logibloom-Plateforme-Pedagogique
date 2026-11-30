<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('guest:professeur')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('professeur.login');
    Route::post('/connexion', [LoginController::class, 'store'])->name('professeur.login.store');
});

Route::middleware('auth:professeur')->group(function () {
    Route::inertia('/accueil', 'Dashboard')->name('professeur.dashboard');
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('professeur.logout');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::resource('apprenants', \App\Http\Controllers\ApprenantController::class);

require __DIR__.'/settings.php';
