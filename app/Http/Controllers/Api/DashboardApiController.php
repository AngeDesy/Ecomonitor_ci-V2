<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alerte;
use App\Models\Animal;
use App\Models\Mesure;
use App\Models\Station;
use App\Models\Zone;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    /**
     * Statistiques générales du dashboard
     */
    public function index()
    {
        $stats = [
            'alertes' => [
                'total' => Alerte::count(),
                'nouvelles' => Alerte::where('statut', 'nouvelle')->count(),
                'critiques' => Alerte::where('niveau', 'critique')->where('statut', 'nouvelle')->count(),
                'en_cours' => Alerte::where('statut', 'en_cours')->count(),
            ],
            'stations' => [
                'total' => Station::count(),
                'actives' => Station::where('statut', 'active')->count(),
                'alertes' => Station::where('statut', 'alerte')->count(),
                'hors_ligne' => Station::where('statut', 'hors_ligne')->count(),
            ],
            'animaux' => [
                'total' => Animal::count(),
                'avec_tracker' => Animal::whereNotNull('tracker_id')->count(),
                'en_danger' => Animal::whereIn('statut_conservation', ['en_danger_critique', 'en_danger'])->count(),
            ],
            'zones' => [
                'total' => Zone::count(),
            ],
        ];

        // Dernières alertes
        $dernieresAlertes = Alerte::with(['station', 'animal', 'zone'])
            ->orderBy('date_detection', 'desc')
            ->limit(10)
            ->get();

        // Dernières mesures moyennes
        $dernieresMesures = Mesure::selectRaw('
                AVG(temperature_air) as temperature,
                AVG(humidite) as humidite,
                AVG(qualite_air_index) as qualite_air,
                AVG(niveau_eau) as niveau_eau
            ')
            ->where('date_mesure', '>=', now()->subHours(24))
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'dernieres_alertes' => $dernieresAlertes,
                'mesures_moyennes' => $dernieresMesures,
            ]
        ]);
    }

    /**
     * Données pour la carte
     */
    public function carte()
    {
        $stations = Station::select('id', 'nom', 'latitude', 'longitude', 'statut', 'type')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $animaux = Animal::select('id', 'nom', 'espece', 'derniere_latitude', 'derniere_longitude', 'statut_tracker')
            ->whereNotNull('derniere_latitude')
            ->whereNotNull('derniere_longitude')
            ->get()
            ->map(function ($animal) {
                return [
                    'id' => $animal->id,
                    'nom' => $animal->nom,
                    'espece' => $animal->espece,
                    'latitude' => $animal->derniere_latitude,
                    'longitude' => $animal->derniere_longitude,
                    'statut' => $animal->statut_tracker,
                ];
            });

        $zones = Zone::select('id', 'nom', 'type_ecosysteme', 'geojson_limites')
            ->whereNotNull('geojson_limites')
            ->get();

        $alertesActives = Alerte::with(['station:id,nom,latitude,longitude', 'animal:id,nom'])
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->select('id', 'titre', 'niveau', 'latitude', 'longitude', 'station_id', 'animal_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stations' => $stations,
                'animaux' => $animaux,
                'zones' => $zones,
                'alertes' => $alertesActives,
            ]
        ]);
    }
}
