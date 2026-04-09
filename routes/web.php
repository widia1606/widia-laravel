<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/index', function () {
    return view('auth.index');
});


Route::get('/movies', function () {
    return view('panel_control.movies');
});

Route::get('/favorites', function () {
    return view('panel_control.favorites');
});
