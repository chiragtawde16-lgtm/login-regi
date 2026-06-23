<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});
 
// Registration Routes
// Registration Routes
Route::get('/signup', [AuthController::class, 'showRegister']);
Route::post('/signup', [AuthController::class, 'register']);


// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout Route
Route::post('/logout', [AuthController::class, 'logout']);

// Dashboard Route (Protected - only for logged-in users)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
