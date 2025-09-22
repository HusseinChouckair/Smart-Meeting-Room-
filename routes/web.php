<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// --- Auth (you already have login routes) ---
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Protected routes ---
Route::middleware('auth')->group(function () {

    // Homepage (Blade that mounts Vue)
    Route::get('/homepage', function () {
        return view('homepage');
    })->name('homepage');

    // Profile page (Blade)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // API: get current user (JSON)
    Route::get('/api/me', [ProfileController::class, 'me'])->name('profile.me');

    // Update profile (name, email, optional password + confirmation)
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Optional root redirect (adjust if you use different login route)
Route::get('/', function () {
    return redirect()->route('login.form'); // ensure login.form exists in your app
});

// --- Catch-all (if you use a Vue SPA) --- keep it LAST
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
