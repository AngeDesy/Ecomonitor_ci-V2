<?php

use App\Http\Controllers\Api\AgentApiController;
use App\Http\Controllers\Api\AlerteApiController;
use App\Http\Controllers\Api\AnimalApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\IoTController;
use App\Http\Controllers\Api\StationApiController;
use App\Http\Controllers\Api\ZoneApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - EcoMonitor Mobile
|--------------------------------------------------------------------------
*/

// ==========================================
// Routes publiques (sans authentification)
// ==========================================

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ==========================================
// Routes protégées (avec authentification)
// ==========================================

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
    });

    // Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardApiController::class, 'index']);
        Route::get('/carte', [DashboardApiController::class, 'carte']);
    });

    // Alertes
    Route::prefix('alertes')->group(function () {
        Route::get('/', [AlerteApiController::class, 'index']);
        Route::get('/stats', [AlerteApiController::class, 'stats']);
        Route::get('/{alerte}', [AlerteApiController::class, 'show']);
        Route::post('/{alerte}/vue', [AlerteApiController::class, 'marquerVue']);
        Route::put('/{alerte}/statut', [AlerteApiController::class, 'updateStatut']);
    });

    // Stations
    Route::prefix('stations')->group(function () {
        Route::get('/', [StationApiController::class, 'index']);
        Route::get('/stats', [StationApiController::class, 'stats']);
        Route::get('/{station}', [StationApiController::class, 'show']);
        Route::get('/{station}/mesures', [StationApiController::class, 'mesures']);
    });

    // Animaux
    Route::prefix('animaux')->group(function () {
        Route::get('/', [AnimalApiController::class, 'index']);
        Route::get('/stats', [AnimalApiController::class, 'stats']);
        Route::get('/positions', [AnimalApiController::class, 'positionsActuelles']);
        Route::get('/{animal}', [AnimalApiController::class, 'show']);
        Route::get('/{animal}/positions', [AnimalApiController::class, 'positions']);
    });

    // Zones
    Route::prefix('zones')->group(function () {
        Route::get('/', [ZoneApiController::class, 'index']);
        Route::get('/geojson', [ZoneApiController::class, 'geojson']);
        Route::get('/{zone}', [ZoneApiController::class, 'show']);
    });

    // Agents
    Route::prefix('agents')->group(function () {
        Route::get('/', [AgentApiController::class, 'index']);
        Route::get('/positions', [AgentApiController::class, 'positionsAgents']);
        Route::get('/{agent}', [AgentApiController::class, 'show']);
        Route::post('/position', [AgentApiController::class, 'updatePosition']);
        Route::post('/localisation/toggle', [AgentApiController::class, 'toggleLocalisation']);
    });
});

// ==========================================
// Routes IoT pour les capteurs Arduino
// ==========================================

Route::prefix('iot')->group(function () {
    Route::get('/ping', [IoTController::class, 'ping']);
    Route::post('/mesure', [IoTController::class, 'storeMesure']);
    Route::post('/mesures/batch', [IoTController::class, 'storeMesuresBatch']);
    Route::post('/position', [IoTController::class, 'storePosition']);
    Route::get('/config/{code_station}', [IoTController::class, 'getConfig']);
    Route::post('/station/status', [IoTController::class, 'updateStationStatus']);
});
