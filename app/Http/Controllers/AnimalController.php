<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Position;
use App\Models\Zone;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with(['zonePrincipale', 'positions' => function ($q) {
            $q->latest('date_position')->limit(1);
        }]);

        if ($request->filled('espece')) {
            $query->where('espece', $request->espece);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_principale_id', $request->zone_id);
        }

        if ($request->filled('conservation')) {
            $query->where('statut_conservation', $request->conservation);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('espece', 'like', "%{$search}%")
                    ->orWhere('identifiant_unique', 'like', "%{$search}%");
            });
        }

        $animaux = $query->orderBy('espece')->orderBy('nom')->paginate(12)->withQueryString();

        $stats = [
            'total' => Animal::count(),
            'suivi_actif' => Animal::where('statut', 'suivi_actif')->count(),
            'en_danger' => Animal::whereIn('statut_conservation', ['CR', 'EN'])->count(),
            'batterie_faible' => Animal::where('batterie_traceur_pct', '<', 20)->whereNotNull('batterie_traceur_pct')->count(),
        ];

        $zones = Zone::orderBy('nom')->get();
        $especes = Animal::distinct()->pluck('espece');

        return view('animaux.index', compact('animaux', 'stats', 'zones', 'especes'));
    }

    public function show(Animal $animal)
    {
        $animal->load(['zonePrincipale', 'alertes' => function ($q) {
            $q->latest('date_detection')->limit(5);
        }]);

        // Positions des dernières 48h
        $positions = $animal->positions()
            ->where('date_position', '>=', now()->subHours(48))
            ->orderBy('date_position')
            ->get();

        // Dernière position
        $dernierePosition = $animal->positions()->latest('date_position')->first();

        // Statistiques de mouvement
        $statsMovement = [
            'distance_24h' => $positions->where('date_position', '>=', now()->subHours(24))->sum('distance_depuis_precedent_m') / 1000,
            'vitesse_moyenne' => $positions->where('date_position', '>=', now()->subHours(24))->avg('vitesse_kmh'),
            'hors_zone_count' => $positions->where('hors_zone_habituelle', true)->count(),
        ];

        return view('animaux.show', compact('animal', 'positions', 'dernierePosition', 'statsMovement'));
    }
}
