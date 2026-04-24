<?php

use Illuminate\Support\Facades\Route;

// Route GET
Route::get('/users', 'UserController@index');

// Route POST
Route::post('/users', 'UserController@store');

// Route PUT/PATCH
Route::put('/users/{id}', 'UserController@update');

// Route DELETE
Route::delete('/users/{id}', 'UserController@destroy');

// Route dengan parameter
Route::get('/users/{id}', 'UserController@show');
