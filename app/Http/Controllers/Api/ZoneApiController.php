<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneApiController extends Controller
{
    /**
     * Liste des zones
     */
    public function index(Request $request)
    {
        $query = Zone::withCount(['stations', 'animaux', 'alertes' => function ($q) {
            $q->whereIn('statut', ['nouvelle', 'en_cours']);
        }]);

        if ($request->filled('type_ecosysteme')) {
            $query->where('type_ecosysteme', $request->type_ecosysteme);
        }

        $zones = $query->orderBy('nom')->get();

        return response()->json([
            'success' => true,
            'data' => $zones
        ]);
    }

    /**
     * Détail d'une zone
     */
    public function show(Zone $zone)
    {
        $zone->loadCount(['stations', 'animaux', 'alertes']);

        // Stations dans cette zone
        $stations = $zone->stations()
            ->select('id', 'nom', 'type', 'statut', 'latitude', 'longitude')
            ->get();

        // Animaux dans cette zone
        $animaux = $zone->animaux()
            ->select('id', 'nom', 'espece', 'statut_conservation', 'derniere_latitude', 'derniere_longitude')
            ->get();

        // Alertes actives
        $alertes = $zone->alertes()
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->orderBy('date_detection', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'zone' => $zone,
                'stations' => $stations,
                'animaux' => $animaux,
                'alertes' => $alertes,
            ]
        ]);
    }

    /**
     * GeoJSON des zones pour la carte
     */
    public function geojson()
    {
        $zones = Zone::whereNotNull('geojson_limites')
            ->select('id', 'nom', 'type_ecosysteme', 'geojson_limites', 'couleur')
            ->get()
            ->map(function ($zone) {
                return [
                    'type' => 'Feature',
                    'properties' => [
                        'id' => $zone->id,
                        'nom' => $zone->nom,
                        'type' => $zone->type_ecosysteme,
                        'couleur' => $zone->couleur,
                    ],
                    'geometry' => $zone->geojson_limites,
                ];
            });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $zones,
        ]);
    }
}
