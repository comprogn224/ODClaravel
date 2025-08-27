<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\InscriptionController;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Routes pour afficher les formulaires
Route::get('/connexion', function () {
    return view('connexion');
})->name('connexion');

Route::get('/inscription', function () {
    return view('inscription');
})->name('inscription');

// Routes pour le traitement des formulaires
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/connexion', [ConnexionController::class, 'store'])->name('connexion.store');
Route::post('/inscription', [InscriptionController::class, 'store'])->name('inscription.store');

// Route protégée pour le tableau de bord
Route::get('/tableau-de-bord', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Déconnexion
Route::post('/deconnexion', [ConnexionController::class, 'logout'])->name('logout');




