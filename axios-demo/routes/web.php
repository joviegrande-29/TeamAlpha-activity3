<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greet', function () {
    return response()->json(['message' => 'Good morning, student!']);
});

Route::post('/status', function () {
    return response()->json(['status' => 'Active', 'note' => 'You are doing great!']);
});

Route::get('/random', function () {
    return response()->json(['random' => rand(10000000, 99999999)]);
});

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello World'
    ]);
});

Route::post('/submit', function () {
    return response()->json([
        'status' => 'Success',
        'message' => 'Foo Bar'
    ]);
});