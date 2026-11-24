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
// Parcelles — responsable (CRUD) et technicien (lecture)
Route::middleware(['auth'])->group(function () {
    Route::get('parcelles', [\App\Http\Controllers\ParcelleController::class, 'index'])
        ->name('parcelles.index');
    Route::get('parcelles/creer', [\App\Http\Controllers\ParcelleController::class, 'create'])
        ->middleware('role:responsable')
        ->name('parcelles.create');
    Route::post('parcelles', [\App\Http\Controllers\ParcelleController::class, 'store'])
        ->middleware('role:responsable')
        ->name('parcelles.store');
    Route::get('parcelles/{parcelle}', [\App\Http\Controllers\ParcelleController::class, 'show'])
        ->name('parcelles.show');
    Route::get('parcelles/{parcelle}/modifier', [\App\Http\Controllers\ParcelleController::class, 'edit'])
        ->middleware('role:responsable')
        ->name('parcelles.edit');
    Route::put('parcelles/{parcelle}', [\App\Http\Controllers\ParcelleController::class, 'update'])
        ->middleware('role:responsable')
        ->name('parcelles.update');
    Route::patch('parcelles/{parcelle}/etat', [\App\Http\Controllers\ParcelleController::class, 'toggleEtat'])
        ->middleware('role:responsable')
        ->name('parcelles.etat');
});

// Campagnes — responsable (CRUD + clôture) et technicien (lecture)
Route::middleware(['auth'])->group(function () {
    Route::get('campagnes', [\App\Http\Controllers\CampagneController::class, 'index'])
        ->name('campagnes.index');
    Route::get('campagnes/creer', [\App\Http\Controllers\CampagneController::class, 'create'])
        ->middleware('role:responsable')
        ->name('campagnes.create');
    Route::post('campagnes', [\App\Http\Controllers\CampagneController::class, 'store'])
        ->middleware('role:responsable')
        ->name('campagnes.store');
    Route::get('campagnes/{campagne}', [\App\Http\Controllers\CampagneController::class, 'show'])
        ->name('campagnes.show');
    Route::patch('campagnes/{campagne}/cloturer', [\App\Http\Controllers\CampagneController::class, 'cloturer'])
        ->middleware('role:responsable')
        ->name('campagnes.cloturer');

    Route::post('campagnes/{campagne}/irrigations', [\App\Http\Controllers\IrrigationController::class, 'store'])
    ->middleware('role:responsable,technicien')
    ->name('campagnes.irrigations.store');
});

// Administration plateforme
Route::middleware(['auth', 'role:administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('exploitations', ExploitationController::class);
    Route::get('utilisateurs', [UserController::class, 'index'])->name('users.index');
    Route::patch('utilisateurs/{user}/role', [UserController::class, 'changeRole'])->name('users.role');
    Route::patch('utilisateurs/{user}/actif', [UserController::class, 'toggleActif'])->name('users.actif');
    Route::resource('varietes', \App\Http\Controllers\Admin\VarieteController::class)
        ->except(['show', 'destroy']);
    Route::patch('varietes/{variete}/archiver', [\App\Http\Controllers\Admin\VarieteController::class, 'archiver'])
        ->name('varietes.archiver');

    Route::get('varietes/{variete}/calendriers', [\App\Http\Controllers\Admin\CalendrierCulturalController::class, 'index'])
        ->name('varietes.calendriers.index');
    Route::post('varietes/{variete}/calendriers', [\App\Http\Controllers\Admin\CalendrierCulturalController::class, 'store'])
        ->name('varietes.calendriers.store');
    Route::delete('varietes/{variete}/calendriers/{calendrier}', [\App\Http\Controllers\Admin\CalendrierCulturalController::class, 'destroy'])
        ->name('varietes.calendriers.destroy');
});

// Espace responsable
Route::middleware(['auth', 'role:responsable'])
    ->prefix('responsable')
    ->name('responsable.')
    ->group(function () {
        Route::get('techniciens', [\App\Http\Controllers\Responsable\TechnicienController::class, 'index'])
            ->name('techniciens.index');
        Route::get('techniciens/creer', [\App\Http\Controllers\Responsable\TechnicienController::class, 'create'])
            ->name('techniciens.create');
        Route::post('techniciens', [\App\Http\Controllers\Responsable\TechnicienController::class, 'store'])
            ->name('techniciens.store');
        Route::get('techniciens/{technicien}/modifier', [\App\Http\Controllers\Responsable\TechnicienController::class, 'edit'])
            ->name('techniciens.edit');
        Route::put('techniciens/{technicien}', [\App\Http\Controllers\Responsable\TechnicienController::class, 'update'])
            ->name('techniciens.update');
        Route::patch('techniciens/{technicien}/actif', [\App\Http\Controllers\Responsable\TechnicienController::class, 'toggleActif'])
            ->name('techniciens.actif');
    });

// Incidents
Route::middleware(['auth'])->group(function () {
    Route::get('incidents', [\App\Http\Controllers\IncidentController::class, 'index'])
        ->name('incidents.index');
    Route::post('campagnes/{campagne}/incidents', [\App\Http\Controllers\IncidentController::class, 'store'])
        ->middleware('role:technicien')
        ->name('campagnes.incidents.store');
    Route::patch('incidents/{incident}/decider', [\App\Http\Controllers\IncidentController::class, 'decider'])
        ->middleware('role:responsable')
        ->name('incidents.decider');
});