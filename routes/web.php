<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/how-it-works', function () {
    return view('how-it-works');
})->name('how-it-works');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

// Authentication Routes
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

// Tournament Routes
Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/{id}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::post('/tournaments/{id}/join', [TournamentController::class, 'join'])->middleware('auth')->name('tournaments.join');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/add-money', [WalletController::class, 'addMoney'])->name('wallet.add-money');
});

// Admin Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/tournaments/create', [TournamentController::class, 'create'])->name('admin.tournaments.create');
        Route::post('/tournaments', [TournamentController::class, 'store'])->name('admin.tournaments.store');
        
        Route::get('/matches/tournament/{id}/create', [\App\Http\Controllers\Admin\MatchController::class, 'create'])->name('admin.matches.create');
        Route::post('/matches', [\App\Http\Controllers\Admin\MatchController::class, 'store'])->name('admin.matches.store');
        Route::put('/matches/{id}/results', [\App\Http\Controllers\Admin\MatchController::class, 'updateResult'])->name('admin.matches.update-result');
    });
});
