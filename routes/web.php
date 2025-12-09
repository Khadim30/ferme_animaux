<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique ou protégée
Route::get('/', function () {
    return view('welcome'); // ou dashboard si authentifié
});

// Authentification (si tu utilises Laravel Breeze ou Jetstream)
Auth::routes();

// Routes accessibles à tous les utilisateurs connectés
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // ou une vue personnalisée
    })->name('dashboard');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    

});

// Routes réservées à l'admin
// Route::middleware(['auth', 'is_admin'])->group(function () {
//     Route::resource('animaux', AnimalController::class);
// });

Route::resource('animals', AnimalController::class);


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


