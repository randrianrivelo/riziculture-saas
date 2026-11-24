<?php

use App\Http\Controllers\Admin\ExploitationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Authentification
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Tableau de bord
Route::get('/tableau-de-bord', fn () => view('tableau-de-bord'))
    ->middleware('auth')->name('tableau-de-bord');

// Parcelles : preuve d'isolation (CRUD au Sprint 2)
Route::get('/parcelles/{parcelle}', fn (\App\Models\Parcelle $parcelle) => view('parcelles.show', compact('parcelle')))
    ->middleware('auth')->name('parcelles.show');

// Administration plateforme
Route::middleware(['auth', 'role:administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('exploitations', ExploitationController::class);
    Route::get('utilisateurs', [UserController::class, 'index'])->name('users.index');
    Route::patch('utilisateurs/{user}/role', [UserController::class, 'changeRole'])->name('users.role');
    Route::patch('utilisateurs/{user}/actif', [UserController::class, 'toggleActif'])->name('users.actif');
});