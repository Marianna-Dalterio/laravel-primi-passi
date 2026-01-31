<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //preparo pacchetto di informazioni
    $salute = [
        'title' => "Benvenuti nel mio progetto Laravel!",
        'description' => "Sto imparando a passare i dati alle views."
    ];
    //dico a Laravel prendi la pagina home e portale questo pacchetto 
    return view('home', $salute);
});
