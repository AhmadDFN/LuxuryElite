<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::inertia('/Home', 'Home', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('landing');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        return Inertia::render('dashboard/Dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('players', PlayerController::class);
    Route::get('/admin-test', function () {

        return 'ADMIN ONLY';
    });
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        return Inertia::render('dashboard/Dashboard');
    });

    Route::resource('players', PlayerController::class);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__ . '/settings.php';
