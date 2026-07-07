<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/feed', function () {
    return view('feed');
});

Route::get('/question', function () {
    return view('question');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});
