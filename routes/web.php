<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        "nama" => "Kurniawan Saputra",
        "email" => "kurniawan@gmail.com"
    ]);
});

Route::get('/home', function () {
    return view('home');
});

// Tampilkan form
Route::get('/form', function () {
    return view('form');
});

// Tangani form POST
Route::post('/form', [MahasiswaController::class, 'store']);

Route::get('/table', [
    MahasiswaController::class,
    'index'
]);
