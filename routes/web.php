<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

// Redirect the homepage to the home route.
Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

// Home and movie listing
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Movie search
Route::get('/search', [HomeController::class, 'search']);

// Movie resource routes
Route::resource('movie', MovieController::class);

// Explore movies
Route::get('/movies/explore', [MovieController::class, 'exploreMovie'])
    ->name('movie.explore');

// User profile
Route::get('/profile', [UserController::class, 'index'])
    ->name('user.profile');

// Delete user
Route::get('/delete/{id}', [UserController::class, 'destroy'])
    ->name('user.destroy');
