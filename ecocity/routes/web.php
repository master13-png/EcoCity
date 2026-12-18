<?php

use App\AccountController;
use App\Applications;
use App\Catalog;
use Illuminate\Support\Facades\Route;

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
Route::get('/', [Catalog::class, 'home']);
Route::view('/about', 'about');
Route::get('/events', [Catalog::class, 'index']);
Route::get('/events/{id}', fn (int $id) => view('event', [
    'event' => Catalog::query()->where('events.id', $id)->firstOrFail(),
]))->whereNumber('id');
Route::view('/volunteer', 'volunteer');
Route::view('/volunteer/thanks', 'thanks');
Route::post('/volunteer', [Applications::class, 'submit']);
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/applications', [Applications::class, 'index']);
    Route::post('/applications/{id}', [Applications::class, 'review']);
});
Route::get('/sitemap.xml', fn () => response()->view('sitemap')->header('Content-Type', 'application/xml'));
Route::get('/robots.txt', function () {
    $rules = "User-agent: *\n";
    foreach (['profile', 'teams', 'users', 'applications', 'notifications', 'audit', 'reports', 'invite', 'events/new'] as $path) {
        $rules .= "Disallow: /$path\n";
    }

    return response($rules.'Sitemap: '.url('sitemap.xml'))->header('Content-Type', 'text/plain');
});
