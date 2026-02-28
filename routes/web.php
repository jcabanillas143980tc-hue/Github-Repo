<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Show the welcome page if you still need it
Route::get('/welcome', function () {
    return view('welcome');
});

// Main page showing posts (or use /posts if you prefer)
Route::get('/', [PostController::class, 'index']);
Route::get('/posts', [PostController::class, 'index']);



