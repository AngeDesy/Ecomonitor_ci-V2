<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Animal;
use App\Models\Mesure;
use App\Models\Station;
use App\Models\Zone;
use App\Services\GeoSurveillanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected GeoSurveillanceService $geoService;

    public function __construct(GeoSurveillanceService $geoService)
    {
        $this->geoService = $geoService;
    }

    /**
     * Affiche le dashboard principal
     */
    public function index()
    {
        // Statistiques globales
        $stats = [
            'zones' => Zone::actif()->count(),
            'stations' => Station::count(),
            'stations_actives' => Station::actif()->connecete()->count(),
            'animaux_suivis' => Animal::suiviActif()->avecTraceur()->count(),
            'alertes_actives' => Alerte::nonResolue()->count(),
            'alertes_critiques' => Alerte::nonResolue()->critique()->count(),
        ];

        // Dernières alertes
        $dernieresAlertes = Alerte::with(['zone', 'station'])
            ->nonResolue()
            ->orderByRaw("CASE niveau WHEN 'critique' THEN 1 WHEN 'alerte' THEN 2 WHEN 'attention' THEN 3 WHEN 'info' THEN 4 ELSE 5 END")
            ->orderBy('date_detection', 'desc')
            ->limit(5)
            ->get();

        // Stations avec problèmes
        $stationsProblemes = Station::where(function ($query) {
            $query->where('statut', '!=', 'actif')
                ->orWhere('niveau_batterie', '<', 20)
                ->orWhere('derniere_communication', '<', now()->subMinutes(30));
        })
            ->with('zone')
            ->limit(5)
            ->get();

        // Mesures moyennes par zone avec pagination
        $zonesPaginator = Zone::with(['stations.derniereMesure'])->actif()->paginate(8);
        $mesuresParZone = $zonesPaginator->getCollection()->map(function ($zone) {
            $mesures = $zone->stations
                ->filter(fn($s) => $s->derniereMesure)
                ->map(fn($s) => $s->derniereMesure);

            if ($mesures->isEmpty()) {
                return [
                    'zone' => $zone->nom,
                    'temperature' => null,
                    'humidite' => null,
                    'pm25' => null,
                ];
            }

            return [
                'zone' => $zone->nom,
                'temperature' => round($mesures->avg('temperature_air'), 1),
                'humidite' => round($mesures->avg('humidite_air'), 1),
                'pm25' => round($mesures->avg('pm25'), 1),
            ];
        });

        // Qualité de l'air globale
        $qualiteAir = $this->getQualiteAirGlobale();

        return view('dashboard.index', compact(
            'stats',
            'dernieresAlertes',
            'stationsProblemes',
            'mesuresParZone',
            'qualiteAir',
            'zonesPaginator'
        ));
    }

    /**
     * Affiche la carte temps réel
     */
    public function carte()
    {
        $zones = Zone::actif()->get();

        return view('dashboard.carte', compact('zones'));
    }

    /**
     * API: Données temps réel pour la carte
     */
    public function getMapData(): JsonResponse
    {
        // Stations avec dernière mesure
        $stations = Station::with(['zone', 'derniereMesure'])
            ->get()
            ->map(function ($station) {
                $mesure = $station->derniereMesure;

                return [
                    'id' => $station->id,
                    'type' => 'station',
                    'code' => $station->code_station,
                    'nom' => $station->nom,
                    'latitude' => (float) $station->latitude,
                    'longitude' => (float) $station->longitude,
                    'statut' => $station->statut,
                    'connecte' => $station->estConnecte(),
                    'niveau_batterie' => $station->niveau_batterie,
                    'zone' => $station->zone?->nom,
                    'derniere_communication' => $station->derniere_communication?->diffForHumans(),
                    'mesure' => $mesure ? [
                        'temperature' => $mesure->temperature_air,
                        'humidite' => $mesure->humidite_air,
                        'pm25' => $mesure->pm25,
                        'date' => $mesure->date_mesure->diffForHumans(),
                    ] : null,
                ];
            });

        // Animaux avec positions
        $animaux = $this->geoService->getPositionsTempsReel();

        // Alertes actives avec localisation
        $alertes = Alerte::nonResolue()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'type' => 'alerte',
                'code' => $a->code_alerte,
                'titre' => $a->titre,
                'niveau' => $a->niveau,
                'latitude' => (float) $a->latitude,
                'longitude' => (float) $a->longitude,
                'date' => $a->date_detection->diffForHumans(),
            ]);

        // Zones
        $zones = Zone::actif()->get()->map(fn($z) => [
            'id' => $z->id,
            'nom' => $z->nom,
            'parc' => $z->parc_naturel,
            'centre_lat' => (float) $z->centre_latitude,
            'centre_lng' => (float) $z->centre_longitude,
            'polygone' => $z->coordonnees_polygone,
            'niveau_protection' => $z->niveau_protection,
        ]);

        return response()->json([
            'stations' => $stations,
            'animaux' => $animaux,
            'alertes' => $alertes,
            'zones' => $zones,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * API: Statistiques temps réel
     */
    public function getStatsTempsReel(): JsonResponse
    {
        return response()->json([
            'alertes_actives' => Alerte::nonResolue()->count(),
            'alertes_critiques' => Alerte::nonResolue()->critique()->count(),
            'stations_connectees' => Station::connecete()->count(),
            'stations_total' => Station::count(),
            'animaux_localises' => Animal::suiviActif()
                ->whereHas('dernierePosition', fn($q) => $q->where('date_position', '>=', now()->subHours(1)))
                ->count(),
            'derniere_alerte' => Alerte::latest('date_detection')->first()?->date_detection?->diffForHumans(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Calcule les mesures moyennes par zone
     */
    private function getMesuresMoyennesParZone(): array
    {
        $zones = Zone::with(['stations.derniereMesure'])->actif()->get();

        return $zones->map(function ($zone) {
            $mesures = $zone->stations
                ->filter(fn($s) => $s->derniereMesure)
                ->map(fn($s) => $s->derniereMesure);

            if ($mesures->isEmpty()) {
                return [
                    'zone' => $zone->nom,
                    'temperature' => null,
                    'humidite' => null,
                    'pm25' => null,
                ];
            }

            return [
                'zone' => $zone->nom,
                'temperature' => round($mesures->avg('temperature_air'), 1),
                'humidite' => round($mesures->avg('humidite_air'), 1),
                'pm25' => round($mesures->avg('pm25'), 1),
            ];
        })->toArray();
    }

    /**
     * Calcule la qualité de l'air globale
     */
    private function getQualiteAirGlobale(): array
    {
        $mesuresRecentes = Mesure::where('date_mesure', '>=', now()->subHour())
            ->whereNotNull('pm25')
            ->get();

        if ($mesuresRecentes->isEmpty()) {
            return [
                'indice' => null,
                'niveau' => 'inconnu',
                'couleur' => 'gray',
            ];
        }

        $pm25Moyen = $mesuresRecentes->avg('pm25');

        // Classification selon les normes OMS
        if ($pm25Moyen <= 12) {
            return ['indice' => round($pm25Moyen), 'niveau' => 'Bon', 'couleur' => 'green'];
        } elseif ($pm25Moyen <= 35) {
            return ['indice' => round($pm25Moyen), 'niveau' => 'Modéré', 'couleur' => 'yellow'];
        } elseif ($pm25Moyen <= 55) {
            return ['indice' => round($pm25Moyen), 'niveau' => 'Mauvais pour sensibles', 'couleur' => 'orange'];
        } elseif ($pm25Moyen <= 150) {
            return ['indice' => round($pm25Moyen), 'niveau' => 'Mauvais', 'couleur' => 'red'];
        } else {
            return ['indice' => round($pm25Moyen), 'niveau' => 'Très mauvais', 'couleur' => 'purple'];
        }
    }
}
