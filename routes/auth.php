<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

/*
 * Toutes les routes d'authentification.
 * Ce fichier est chargé depuis routes/web.php par : require __DIR__.'/auth.php';
 *
 * Middlewares utilisés :
 *   guest    => réservé aux visiteurs NON connectés (un connecté est redirigé)
 *   auth     => réservé aux utilisateurs connectés
 *   verified => réservé aux utilisateurs dont l'email est vérifié
 *   role:xxx => réservé à un rôle précis (notre middleware EnsureUserHasRole)
 *   throttle:5,1 => maximum 5 requêtes par minute (protection contre les attaques par force brute)
 *   signed   => l'URL doit porter une signature valide (impossible à falsifier)
 *
 * Les noms de routes ->name('...') servent à générer les liens avec route('nom').
 * Certains noms (password.reset, verification.verify...) sont imposés car Laravel
 * les utilise pour construire les liens dans les emails : ne pas les renommer.
 */

// ---------- Visiteurs non connectés ----------
Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Connexion (limitée à 5 tentatives par minute)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Mot de passe oublié
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// ---------- Connecté, email pas forcément vérifié ----------
Route::middleware('auth')->group(function () {
    // Déconnexion (en POST pour éviter qu'un simple lien puisse déconnecter l'utilisateur)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Page "Vérifiez votre email"
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');

    // Lien reçu par email : le middleware 'signed' refuse tout lien modifié ou falsifié
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');

    // Renvoyer l'email de vérification (6 fois par minute maximum)
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');
});

// ---------- Connecté ET email vérifié ----------
// Toutes les fonctionnalités de la plateforme (QR codes, statistiques...) vont ici.
Route::middleware(['auth', 'verified'])->group(function () {
    // Placeholder : à remplacer par le tableau de bord (tâche 9)
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Routes réservées aux administrateurs (URL commençant par /admin)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/', fn () => 'Espace admin')->name('admin.home');
    });
});
