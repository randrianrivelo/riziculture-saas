<?php

use App\Http\Controllers\Admin\ExploitationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AccueilController;

// Page d'accueil publique
Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/demo', [\App\Http\Controllers\DemoController::class, 'index'])->name('demo');

// Authentification
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register'])->name('register.post');
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Changement de langue (liste blanche)
Route::get('/langue/{locale}', function ($locale) {
    if (! in_array($locale, ['mg', 'fr'])) {
        abort(404);
    }
    session(['locale' => $locale]);
    return back();
})->name('langue.switch');

// Authentification
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'store'])->name('onboarding.store');
});

// Tableau de bord
Route::get('/tableau-de-bord', \App\Http\Controllers\TableauDeBordController::class)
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

// Stocks (intrants + mouvements)
Route::middleware(['auth'])->group(function () {
    Route::get('intrants', [\App\Http\Controllers\IntrantController::class, 'index'])
        ->name('intrants.index');
    Route::get('intrants/creer', [\App\Http\Controllers\IntrantController::class, 'create'])
        ->middleware('role:responsable')
        ->name('intrants.create');
    Route::post('intrants', [\App\Http\Controllers\IntrantController::class, 'store'])
        ->middleware('role:responsable')
        ->name('intrants.store');
    Route::get('intrants/{intrant}', [\App\Http\Controllers\IntrantController::class, 'show'])
        ->name('intrants.show');
    Route::post('intrants/{intrant}/mouvements', [\App\Http\Controllers\MouvementStockController::class, 'store'])
        ->middleware('role:responsable,technicien')
        ->name('intrants.mouvements.store');
});

// Récoltes
Route::middleware(['auth'])->group(function () {
    Route::get('recoltes', [\App\Http\Controllers\RecolteController::class, 'index'])
        ->name('recoltes.index');
    Route::post('campagnes/{campagne}/recoltes', [\App\Http\Controllers\RecolteController::class, 'store'])
        ->middleware('role:responsable,technicien')
        ->name('campagnes.recoltes.store');
});

// Finances
Route::middleware(['auth', 'role:responsable'])->group(function () {
    Route::get('finances', [\App\Http\Controllers\TransactionFinanciereController::class, 'index'])
        ->name('finances.index');
    Route::get('finances/creer', [\App\Http\Controllers\TransactionFinanciereController::class, 'create'])
        ->name('finances.create');
    Route::post('finances', [\App\Http\Controllers\TransactionFinanciereController::class, 'store'])
        ->name('finances.store');
});

// Notifications (tous les rôles authentifiés)
Route::middleware(['auth'])->group(function () {
    Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::patch('notifications/{id}/lue', [\App\Http\Controllers\NotificationController::class, 'marquerLue'])
        ->name('notifications.lue');
    Route::patch('notifications/tout-lues', [\App\Http\Controllers\NotificationController::class, 'toutMarquerLues'])
        ->name('notifications.tout_lues');
});

// Estimations
Route::middleware(['auth'])->group(function () {
    Route::get('campagnes/{campagne}/estimation', [\App\Http\Controllers\EstimationController::class, 'show'])
        ->name('estimations.show');
    Route::post('campagnes/{campagne}/estimation/recalculer', [\App\Http\Controllers\EstimationController::class, 'recalculer'])
        ->middleware('role:responsable')
        ->name('estimations.recalculer');
});

// Supervision (admin uniquement)
Route::middleware(['auth', 'role:administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('supervision', [\App\Http\Controllers\Admin\SupervisionController::class, 'index'])
        ->name('supervision.index');
});
// Estimations
Route::middleware(['auth'])->group(function () {
    Route::get('estimations', [\App\Http\Controllers\EstimationController::class, 'index'])
        ->name('estimations.index');
        
    Route::get('campagnes/{campagne}/estimation', [\App\Http\Controllers\EstimationController::class, 'show'])
        ->name('estimations.show');
        
    Route::post('campagnes/{campagne}/estimation/recalculer', [\App\Http\Controllers\EstimationController::class, 'recalculer'])
        ->middleware('role:responsable')
        ->name('estimations.recalculer');
});