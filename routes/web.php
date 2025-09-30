<?php

use Illuminate\Support\Facades\Route;

// Testpagina
Route::get('/test', function () {
    return view('test');
});

// Tailwind demo pagina
Route::get('/', function () {
    return view('tailwind_demo');
});

