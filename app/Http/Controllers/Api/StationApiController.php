<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;

class StationApiController extends Controller
{
    /**
     * Liste des stations
     */
    public function index(Request $request)
    {
        $query = Station::with('zone:id,nom');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        $stations = $query->orderBy('nom')->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $stations
        ]);
    }

    /**
     * Détail d'une station avec ses dernières mesures
     */
    public function show(Station $station)
    {
        $station->load('zone');

        // Dernière mesure
        $derniereMesure = $station->mesures()->latest('date_mesure')->first();

        // Mesures des dernières 24h pour graphiques
        $mesures24h = $station->mesures()
            ->where('date_mesure', '>=', now()->subHours(24))
            ->orderBy('date_mesure')
            ->get(['date_mesure', 'temperature_air', 'humidite', 'qualite_air_index', 'niveau_eau']);

        // Alertes actives de cette station
        $alertesActives = $station->alertes()
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->orderBy('date_detection', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'station' => $station,
                'derniere_mesure' => $derniereMesure,
                'mesures_24h' => $mesures24h,
                'alertes_actives' => $alertesActives,
            ]
        ]);
    }

    /**
     * Mesures d'une station (historique)
     */
    public function mesures(Request $request, Station $station)
    {
        $request->validate([
            'depuis' => 'nullable|date',
            'jusqu_a' => 'nullable|date',
            'limite' => 'nullable|integer|min:1|max:1000',
        ]);

        $query = $station->mesures()->orderBy('date_mesure', 'desc');

        if ($request->filled('depuis')) {
            $query->where('date_mesure', '>=', $request->depuis);
        }

        if ($request->filled('jusqu_a')) {
            $query->where('date_mesure', '<=', $request->jusqu_a);
        }

        $mesures = $query->limit($request->get('limite', 100))->get();

        return response()->json([
            'success' => true,
            'data' => $mesures
        ]);
    }

    /**
     * Statistiques des stations
     */
    public function stats()
    {
        $stats = [
            'total' => Station::count(),
            'par_statut' => [
                'actives' => Station::where('statut', 'active')->count(),
                'maintenance' => Station::where('statut', 'maintenance')->count(),
                'hors_ligne' => Station::where('statut', 'hors_ligne')->count(),
                'alerte' => Station::where('statut', 'alerte')->count(),
            ],
            'par_type' => Station::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'batterie_faible' => Station::where('niveau_batterie', '<', 20)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
