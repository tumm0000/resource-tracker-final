<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Publieke Routes (Iedereen kan deze zien) ---
Route::get('/', function () { 
    return view('welcome'); 
})->name('home');

route::get('/faq', function() {
    return view('faq');
})->name('faq');

route::get('/contact', function() {
    return view('contact');
})->name('contact');



// --- Resource Routes (Artikelen bekijken) ---
Route::get('/resources', [ResourceController::class, 'index'])->name('resources');
Route::get('/resources/{id}', [ResourceController::class, 'show'])->name('resource.show');


// --- Auth: Gasten (Alleen voor mensen die NIET zijn ingelogd) ---
Route::middleware('guest')->group(function () {
    // Registreren
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Inloggen
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});


// --- Auth: Beveiligde Routes (Alleen voor ingelogde gebruikers) ---
Route::middleware('auth')->group(function () {
    // Dashboard & Beheer
    Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ResourceController::class, 'dashboard'])->name('bookings.dashboard');
    
    // Boeking routes via de nieuwe BookingController
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});
    
    // Uitloggen
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Boekingen (Overzicht & Annuleren)
    Route::get('/bookings', function () { 
        return view('bookings'); 
    })->name('bookings');
    
    Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});