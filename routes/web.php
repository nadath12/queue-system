<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Livewire\Role;
use App\Livewire\Counter;
use App\Livewire\UnderConstruction;

Route::get('/counter', Counter::class);

Route::get('/under-construction', UnderConstruction::class);

Route::get('/',  Counter::class);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/roles', Role::class)->name('roles');
});


Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $user = Socialite::driver('google')->user();
    // Handle user info (login/register)
});
