<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalApiController extends Controller
{
    /**
     * Liste des animaux
     */
    public function index(Request $request)
    {
        $query = Animal::with('zone:id,nom');

        if ($request->filled('espece')) {
            $query->where('espece', 'like', '%' . $request->espece . '%');
        }

        if ($request->filled('statut_conservation')) {
            $query->where('statut_conservation', $request->statut_conservation);
        }

        if ($request->filled('statut_tracker')) {
            $query->where('statut_tracker', $request->statut_tracker);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        if ($request->filled('avec_tracker')) {
            $query->whereNotNull('tracker_id');
        }

        $animaux = $query->orderBy('nom')->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $animaux
        ]);
    }

    /**
     * Détail d'un animal avec ses positions
     */
    public function show(Animal $animal)
    {
        $animal->load('zone');

        // Dernières positions (trajectoire)
        $positions = $animal->positions()
            ->orderBy('date_position', 'desc')
            ->limit(50)
            ->get(['latitude', 'longitude', 'date_position', 'vitesse', 'altitude']);

        // Alertes liées à cet animal
        $alertes = $animal->alertes()
            ->orderBy('date_detection', 'desc')
            ->limit(10)
            ->get();

        // Statistiques de mouvement
        $statsMovement = [
            'distance_24h' => $this->calculerDistance($animal, 24),
            'vitesse_moyenne' => $animal->positions()
                ->where('date_position', '>=', now()->subHours(24))
                ->avg('vitesse'),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'animal' => $animal,
                'positions' => $positions,
                'alertes' => $alertes,
                'stats_mouvement' => $statsMovement,
            ]
        ]);
    }

    /**
     * Positions d'un animal (historique)
     */
    public function positions(Request $request, Animal $animal)
    {
        $request->validate([
            'depuis' => 'nullable|date',
            'jusqu_a' => 'nullable|date',
            'limite' => 'nullable|integer|min:1|max:1000',
        ]);

        $query = $animal->positions()->orderBy('date_position', 'desc');

        if ($request->filled('depuis')) {
            $query->where('date_position', '>=', $request->depuis);
        }

        if ($request->filled('jusqu_a')) {
            $query->where('date_position', '<=', $request->jusqu_a);
        }

        $positions = $query->limit($request->get('limite', 100))->get();

        return response()->json([
            'success' => true,
            'data' => $positions
        ]);
    }

    /**
     * Positions de tous les animaux (pour la carte)
     */
    public function positionsActuelles()
    {
        $animaux = Animal::whereNotNull('derniere_latitude')
            ->whereNotNull('derniere_longitude')
            ->select('id', 'nom', 'espece', 'derniere_latitude', 'derniere_longitude', 
                     'derniere_position_at', 'statut_tracker', 'statut_conservation')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $animaux
        ]);
    }

    /**
     * Statistiques des animaux
     */
    public function stats()
    {
        $stats = [
            'total' => Animal::count(),
            'avec_tracker' => Animal::whereNotNull('tracker_id')->count(),
            'par_statut_conservation' => Animal::selectRaw('statut_conservation, COUNT(*) as count')
                ->groupBy('statut_conservation')
                ->pluck('count', 'statut_conservation'),
            'par_statut_tracker' => Animal::selectRaw('statut_tracker, COUNT(*) as count')
                ->whereNotNull('tracker_id')
                ->groupBy('statut_tracker')
                ->pluck('count', 'statut_tracker'),
            'especes' => Animal::selectRaw('espece, COUNT(*) as count')
                ->groupBy('espece')
                ->orderByDesc('count')
                ->limit(10)
                ->pluck('count', 'espece'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Calculer la distance parcourue
     */
    private function calculerDistance(Animal $animal, int $heures): float
    {
        $positions = $animal->positions()
            ->where('date_position', '>=', now()->subHours($heures))
            ->orderBy('date_position')
            ->get(['latitude', 'longitude']);

        $distance = 0;
        for ($i = 1; $i < $positions->count(); $i++) {
            $distance += $this->haversine(
                $positions[$i - 1]->latitude,
                $positions[$i - 1]->longitude,
                $positions[$i]->latitude,
                $positions[$i]->longitude
            );
        }

        return round($distance, 2);
    }

    /**
     * Formule de Haversine pour calculer la distance entre 2 points GPS
     */
    private function haversine($lat1, $lon1, $lat2, $lon2): float
    {
        $r = 6371; // Rayon de la Terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $r * $c;
    }
}
