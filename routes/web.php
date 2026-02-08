<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    route::get('/user', function () {
        return view('user.user_index');
    })->name('user');
    // Route::get('/user', [UserController::class, 'index'])->name('user.user_index');

});

