<?php

use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\MetriqueController;
use App\Http\Controllers\NotionController;
use App\Http\Controllers\ParcoursController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('auth:professeur')->group(function () {
    Route::inertia('/accueil', 'Dashboard')->name('professeur.dashboard');
    Route::inertia('/plus', 'Plus')->name('professeur.plus');
    Route::resource('metriques', MetriqueController::class)->except('show');
    Route::resource('parcours', ParcoursController::class);
    Route::resource('seances', SeanceController::class);
    Route::resource('notions', NotionController::class);
    Route::resource('apprenants', ApprenantController::class);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
