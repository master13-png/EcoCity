<?php

use App\AccountController;
use App\Applications;
use App\Catalog;
use App\Directory;
use App\EventAdmin;
use App\Inbox;
use App\Registrations;
use App\Reports;
use App\Teams;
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
Route::get('/invite/{token}', [Teams::class, 'invitation']);
Route::middleware('auth')->group(function () {
    Route::post('/invite/{token}', [Teams::class, 'invitation']);
    Route::get('/teams', [Teams::class, 'index']);
    foreach (['/teams/new', '/teams/{id}/edit'] as $url) {
        Route::get($url, [Teams::class, 'edit']);
        Route::post($url, [Teams::class, 'save']);
    }
    Route::get('/teams/{id}', fn (int $id) => view('team', ['team' => recordOf('teams', $id)]))->whereNumber('id');
    Route::post('/teams/{id}/{action}/{target?}', [Teams::class, 'action'])->whereNumber(['id', 'target']);
});
Route::middleware(['auth', 'can:admin'])->group(function () {
    foreach (['/events/new', '/events/{id}/edit'] as $url) {
        Route::get($url, [EventAdmin::class, 'edit']);
        Route::post($url, [EventAdmin::class, 'save']);
    }
    Route::post('/events/{id}/{action}', [EventAdmin::class, 'action'])
        ->whereIn('action', ['status', 'delete', 'attendance']);
});
Route::post('/events/{id}/{action}/{target?}', [Registrations::class, 'handle'])
    ->middleware('auth')->whereNumber(['id', 'target'])->whereIn('action', ['register', 'wait', 'cancel', 'remove']);
Route::middleware('auth')->group(function () {
    Route::view('/notifications', 'notifications');
    Route::post('/notifications/{id?}', [Inbox::class, 'mark'])->whereNumber('id');
    Route::get('/audit', [Inbox::class, 'audit'])->middleware('can:admin');
});
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/users', [Directory::class, 'index']);
    Route::get('/users/export.csv', [Directory::class, 'index']);
    Route::post('/users/{id}/{action}', [Directory::class, 'change'])->whereIn('action', ['block', 'unblock']);
});
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/reports', [Reports::class, 'index']);
    Route::get('/reports/events/{id}.csv', [Reports::class, 'detail']);
    Route::get('/reports/events/{id}', [Reports::class, 'detail'])->whereNumber('id');
});
