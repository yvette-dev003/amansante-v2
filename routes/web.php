<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/astuces', function () {
    return view('astuces');
});

Route::get('/temoignages', function () {
    return view('temoignages');
});

// Page d'accueil
Route::get('/', function () {
    return view('accueil'); // ton fichier accueil.blade.php
});

// Page Boutique
Route::get('/boutique', function () {
    return view('boutique'); // ton fichier boutique.blade.php
});

// Page Astuces
Route::get('/astuces', function () {
    return view('astuces'); // ton fichier astuces.blade.php
});

// Page Témoignages
Route::get('/temoignages', function () {
    return view('temoignages'); // ton fichier temoignages.blade.php
});

// Page Contact
Route::get('/contact', function () {
    return view('contact'); // ton fichier contact.blade.php
});