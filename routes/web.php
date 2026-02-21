<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\SeuilAlerteController;
use App\Http\Controllers\ParcController;
use Illuminate\Support\Facades\Route;

// Page d'accueil redirige vers le dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentification Laravel
// use Illuminate\Support\Facades\Auth;
Auth::routes(['register' => false]);

// Toutes les routes protégées par 'auth' sauf accueil et auth
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/carte', [DashboardController::class, 'carte'])->name('carte');


    // API internes (pour la carte temps réel)
    Route::get('/api/map-data', [DashboardController::class, 'getMapData'])->name('api.map-data');
    Route::get('/api/stats-temps-reel', [DashboardController::class, 'getStatsTempsReel'])->name('api.stats');

    // Alertes
    Route::get('/alertes', [AlerteController::class, 'index'])->name('alertes.index');
    Route::get('/alertes/{alerte}', [AlerteController::class, 'show'])->name('alertes.show');
    Route::patch('/alertes/{alerte}/statut', [AlerteController::class, 'updateStatut'])->name('alertes.update-statut');
    Route::post('/alertes/marquer-vues', [AlerteController::class, 'marquerVue'])->name('alertes.marquer-vues');

    // Stations
    Route::get('/stations', [StationController::class, 'index'])->name('stations.index');
    Route::get('/stations/{station}', [StationController::class, 'show'])->name('stations.show');

    // Animaux
    Route::get('/animaux', [AnimalController::class, 'index'])->name('animaux.index');
    Route::get('/animaux/{animal}', [AnimalController::class, 'show'])->name('animaux.show');

    // Zones

    Route::get('/zones', [ZoneController::class, 'index'])->name('zones.index');
    Route::get('/zones/{zone}', [ZoneController::class, 'show'])->name('zones.show');
    Route::delete('/zones/{zone}', [ZoneController::class, 'destroy'])->name('zones.destroy');

    // Parcs & Réserves
    Route::get('/parcs', [ParcController::class, 'index'])->name('parcs.index');
    Route::get('/parcs/{parcNom}', [ParcController::class, 'show'])->name('parcs.show');
    Route::delete('/parcs/{parcNom}', [ParcController::class, 'destroy'])->name('parcs.destroy');

    // Agents
    Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show');


    // Seuils d'alerte
    Route::get('/seuils', [SeuilAlerteController::class, 'index'])->name('seuils.index');
    Route::get('/seuils/{seuil}/edit', [SeuilAlerteController::class, 'edit'])->name('seuils.edit');
    Route::put('/seuils/{seuil}', [SeuilAlerteController::class, 'update'])->name('seuils.update');
    Route::patch('/seuils/{seuil}/toggle', [SeuilAlerteController::class, 'toggleActif'])->name('seuils.toggle');

    // Profil admin
    Route::view('/profil', 'profile')->name('profile');
});


Auth::routes();

Route::get('/index.dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('index.dashboard');
