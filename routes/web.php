<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Activité 6
Route::get('/bonjour', function () {
    return 'Bonjour Laravel !';
});

Route::get('/contact', function () {
    return 'Page de contact';
});

// Activité 7
Route::get('/produits/{id}', function ($id) {
    return 'Produit numero : ' . $id;
})->whereNumber('id');

// Activité 11
Route::get('/produits', [ProduitController::class, 'index']);