<?php

use App\AccountController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'account')->name('login');
    Route::view('/register', 'account');
    Route::post('/register', [AccountController::class, 'save']);
    Route::post('/login', [AccountController::class, 'login']);
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AccountController::class, 'profile']);
    Route::post('/profile', [AccountController::class, 'save']);
    Route::view('/profile/password', 'account');
    Route::post('/profile/password', [AccountController::class, 'password']);
    Route::post('/logout', [AccountController::class, 'logout']);
    Route::redirect('/teams', '/profile');
});
