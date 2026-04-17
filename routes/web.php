<?php

use Illuminate\Support\Facades\Route;

// Route 1: simple text
Route::get('/halo', function () {
    return 'Halo!';
});

// Route 2: tampilkan view
Route::get('/project', function () {
    return view('project');
});

// Route 3: route dengan parameter
Route::get('/halo/{nama}', function ($nama) {
    return "Halo $nama!";
});

