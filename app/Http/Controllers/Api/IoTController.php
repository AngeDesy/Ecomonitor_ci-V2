<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesure;
use App\Models\Station;
use App\Services\AlerteDetectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class IoTController extends Controller
{
    protected AlerteDetectionService $alerteService;

    public function __construct(AlerteDetectionService $alerteService)
    {
        $this->alerteService = $alerteService;
    }

    /**
     * Recevoir des données d'un capteur Arduino
     * POST /api/iot/mesure
     */
    public function storeMesure(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code_station' => 'required|string|exists:stations,code_station',
            'api_key' => 'required|string',

            // Données météorologiques (optionnelles)
            'temperature_air' => 'nullable|numeric|between:-50,60',
            'humidite_air' => 'nullable|numeric|between:0,100',
            'pression_atmospherique' => 'nullable|numeric|between:800,1200',
            'vitesse_vent' => 'nullable|numeric|min:0',
            'direction_vent' => 'nullable|integer|between:0,360',
            'precipitation' => 'nullable|numeric|min:0',
            'rayonnement_solaire' => 'nullable|numeric|min:0',
            'indice_uv' => 'nullable|numeric|between:0,15',

            // Qualité de l'air
            'pm25' => 'nullable|numeric|min:0',
            'pm10' => 'nullable|numeric|min:0',
            'co2' => 'nullable|numeric|min:0',
            'co' => 'nullable|numeric|min:0',
            'no2' => 'nullable|numeric|min:0',
            'o3' => 'nullable|numeric|min:0',

            // Données hydrologiques
            'temperature_eau' => 'nullable|numeric|between:-10,50',
            'niveau_eau' => 'nullable|numeric',
            'ph_eau' => 'nullable|numeric|between:0,14',
            'oxygene_dissous' => 'nullable|numeric|min:0',
            'turbidite' => 'nullable|numeric|min:0',
            'conductivite' => 'nullable|numeric|min:0',

            // Sol
            'temperature_sol' => 'nullable|numeric|between:-20,60',
            'humidite_sol' => 'nullable|numeric|between:0,100',
            'ph_sol' => 'nullable|numeric|between:0,14',

            // Biodiversité
            'niveau_sonore_db' => 'nullable|integer|min:0',
            'detection_mouvement' => 'nullable|boolean',

            // Métadonnées station
            'niveau_batterie' => 'nullable|integer|between:0,100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Vérifier l'API key (simple pour Arduino)
        $apiKey = config('eco2.iot_api_key', 'eco2-iot-secret-key');
        if ($request->api_key !== $apiKey) {
            Log::warning('IoT: Tentative avec API key invalide', [
                'code_station' => $request->code_station,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'API key invalide',
            ], 401);
        }

        // Récupérer la station
        $station = Station::where('code_station', $request->code_station)->first();

        if (!$station) {
            return response()->json([
                'success' => false,
                'error' => 'Station non trouvée',
            ], 404);
        }

        try {
            // Créer la mesure
            $mesure = Mesure::create([
                'station_id' => $station->id,
                'date_mesure' => now(),
                // Météo
                'temperature_air' => $request->temperature_air,
                'humidite_air' => $request->humidite_air,
                'pression_atmospherique' => $request->pression_atmospherique,
                'vitesse_vent' => $request->vitesse_vent,
                'direction_vent' => $request->direction_vent,
                'precipitation' => $request->precipitation,
                'rayonnement_solaire' => $request->rayonnement_solaire,
                'indice_uv' => $request->indice_uv,
                // Qualité air
                'pm25' => $request->pm25,
                'pm10' => $request->pm10,
                'co2' => $request->co2,
                'co' => $request->co,
                'no2' => $request->no2,
                'o3' => $request->o3,
                // Hydrologie
                'temperature_eau' => $request->temperature_eau,
                'niveau_eau' => $request->niveau_eau,
                'ph_eau' => $request->ph_eau,
                'oxygene_dissous' => $request->oxygene_dissous,
                'turbidite' => $request->turbidite,
                'conductivite' => $request->conductivite,
                // Sol
                'temperature_sol' => $request->temperature_sol,
                'humidite_sol' => $request->humidite_sol,
                'ph_sol' => $request->ph_sol,
                // Biodiversité
                'niveau_sonore_db' => $request->niveau_sonore_db,
                'detection_mouvement' => $request->detection_mouvement ?? false,
                'donnees_valides' => true,
            ]);

            // Mettre à jour la station
            $station->update([
                'derniere_communication' => now(),
                'niveau_batterie' => $request->niveau_batterie ?? $station->niveau_batterie,
                'statut' => 'actif',
            ]);

            // Analyser les données pour détecter des alertes
            $alertes = $this->alerteService->analyserMesure($mesure);

            Log::info('IoT: Mesure reçue', [
                'station' => $station->code_station,
                'mesure_id' => $mesure->id,
                'alertes_generees' => count($alertes),
            ]);

            return response()->json([
                'success' => true,
                'mesure_id' => $mesure->id,
                'alertes' => count($alertes),
                'timestamp' => now()->toIso8601String(),
            ], 201);
        } catch (\Exception $e) {
            Log::error('IoT: Erreur création mesure', [
                'station' => $request->code_station,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur',
            ], 500);
        }
    }

    /**
     * Recevoir un batch de mesures (pour envoi différé)
     * POST /api/iot/mesures/batch
     */
    public function storeMesuresBatch(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code_station' => 'required|string|exists:stations,code_station',
            'api_key' => 'required|string',
            'mesures' => 'required|array|min:1|max:100',
            'mesures.*.timestamp' => 'required|date',
            'mesures.*.data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $apiKey = config('eco2.iot_api_key', 'eco2-iot-secret-key');
        if ($request->api_key !== $apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key invalide',
            ], 401);
        }

        $station = Station::where('code_station', $request->code_station)->first();

        $created = 0;
        $errors = [];

        foreach ($request->mesures as $index => $mesureData) {
            try {
                $data = $mesureData['data'];
                $data['station_id'] = $station->id;
                $data['date_mesure'] = $mesureData['timestamp'];
                $data['donnees_valides'] = true;

                Mesure::create($data);
                $created++;
            } catch (\Exception $e) {
                $errors[] = [
                    'index' => $index,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $station->update([
            'derniere_communication' => now(),
            'statut' => 'actif',
        ]);

        return response()->json([
            'success' => true,
            'created' => $created,
            'errors' => $errors,
        ], 201);
    }

    /**
     * Recevoir une position GPS d'animal (traceur)
     * POST /api/iot/position
     */
    public function storePosition(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'identifiant_animal' => 'required|string|exists:animaux,identifiant_unique',
            'api_key' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'altitude_m' => 'nullable|numeric',
            'precision_m' => 'nullable|numeric|min:0',
            'vitesse_kmh' => 'nullable|numeric|min:0',
            'direction_degres' => 'nullable|integer|between:0,360',
            'niveau_batterie' => 'nullable|integer|between:0,100',
            'activite' => 'nullable|string|in:repos,deplacement,alimentation,chasse,reproduction,fuite,inconnu',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $apiKey = config('eco2.iot_api_key', 'eco2-iot-secret-key');
        if ($request->api_key !== $apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key invalide',
            ], 401);
        }

        $animal = \App\Models\Animal::where('identifiant_unique', $request->identifiant_animal)->first();

        if (!$animal) {
            return response()->json([
                'success' => false,
                'error' => 'Animal non trouvé',
            ], 404);
        }

        try {
            // Calculer la distance depuis la dernière position
            $dernierePosition = $animal->dernierePosition;
            $distance = null;

            if ($dernierePosition) {
                $distance = $dernierePosition->distanceVers($request->latitude, $request->longitude);
            }

            // Créer la position
            $position = \App\Models\Position::create([
                'animal_id' => $animal->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'altitude_m' => $request->altitude_m,
                'precision_m' => $request->precision_m,
                'date_position' => now(),
                'vitesse_kmh' => $request->vitesse_kmh,
                'direction_degres' => $request->direction_degres,
                'distance_depuis_precedent_m' => $distance,
                'source' => 'gps_collier',
                'activite' => $request->activite ?? 'inconnu',
                'donnees_valides' => true,
                'niveau_batterie_traceur' => $request->niveau_batterie,
            ]);

            // Mettre à jour la batterie du traceur
            if ($request->niveau_batterie !== null) {
                $animal->update(['batterie_traceur_pct' => $request->niveau_batterie]);
            }

            // Analyser la position (géosurveillance)
            app(\App\Services\GeoSurveillanceService::class)->analyserPosition($position);

            return response()->json([
                'success' => true,
                'position_id' => $position->id,
                'timestamp' => now()->toIso8601String(),
            ], 201);
        } catch (\Exception $e) {
            Log::error('IoT: Erreur création position', [
                'animal' => $request->identifiant_animal,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur',
            ], 500);
        }
    }

    /**
     * Heartbeat pour vérifier la connectivité
     * GET /api/iot/ping
     */
    public function ping(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'pong',
            'timestamp' => now()->toIso8601String(),
            'server_time' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Récupérer la configuration pour une station
     * GET /api/iot/config/{code_station}
     */
    public function getConfig(Request $request, string $codeStation): JsonResponse
    {
        $apiKey = $request->header('X-API-Key') ?? $request->api_key;
        $expectedKey = config('eco2.iot_api_key', 'eco2-iot-secret-key');

        if ($apiKey !== $expectedKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key invalide',
            ], 401);
        }

        $station = Station::where('code_station', $codeStation)->first();

        if (!$station) {
            return response()->json([
                'success' => false,
                'error' => 'Station non trouvée',
            ], 404);
        }

        // Récupérer les seuils d'alerte pour la zone
        $seuils = \App\Models\SeuilAlerte::where(function ($query) use ($station) {
            $query->whereNull('zone_id')
                ->orWhere('zone_id', $station->zone_id);
        })->actif()->get();

        return response()->json([
            'success' => true,
            'station' => [
                'id' => $station->id,
                'code' => $station->code_station,
                'nom' => $station->nom,
                'type' => $station->type_station,
                'capteurs' => $station->capteurs_installes,
            ],
            'config' => [
                'intervalle_mesure_seconds' => 300, // 5 minutes
                'intervalle_envoi_seconds' => 300,
                'mode_economie_energie' => false,
            ],
            'seuils' => $seuils->map(fn($s) => [
                'parametre' => $s->parametre,
                'critique_min' => $s->seuil_critique_min,
                'critique_max' => $s->seuil_critique_max,
                'alerte_min' => $s->seuil_alerte_min,
                'alerte_max' => $s->seuil_alerte_max,
            ]),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Signaler un problème de station
     * POST /api/iot/station/status
     */
    public function updateStationStatus(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code_station' => 'required|string|exists:stations,code_station',
            'api_key' => 'required|string',
            'statut' => 'required|string|in:actif,maintenance,hors_service',
            'niveau_batterie' => 'nullable|integer|between:0,100',
            'erreur' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $apiKey = config('eco2.iot_api_key', 'eco2-iot-secret-key');
        if ($request->api_key !== $apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key invalide',
            ], 401);
        }

        $station = Station::where('code_station', $request->code_station)->first();

        $station->update([
            'statut' => $request->statut,
            'niveau_batterie' => $request->niveau_batterie ?? $station->niveau_batterie,
            'derniere_communication' => now(),
        ]);

        // Créer une alerte si problème
        if ($request->statut !== 'actif' || ($request->niveau_batterie && $request->niveau_batterie < 15)) {
            $this->alerteService->creerAlerteEquipement($station, $request->erreur);
        }

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour',
        ]);
    }
}
