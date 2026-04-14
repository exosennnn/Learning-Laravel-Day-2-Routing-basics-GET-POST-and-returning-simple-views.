<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return '<h1>Hello, Jay! Welcome to Day 2.</h1>';
});

Route::get('/about', function () {
    return view('about'); // Notice we don't need the ".blade.php" extension
});

Route::get('/user/{name}', function ($name) {
    return "The user's name is " . $name;
});

// The Basic Route
Route::get('/contact', function () {
    return view('contact');
});

// The Extra Credit: Dynamic Route
Route::get('/greet/{friend}', function ($friend) {
    return "<h1>Hello, " . ucfirst($friend) . "!</h1>";
});