<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\Station;
use App\Models\Animal;
use App\Models\Alerte;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index(Request $request)
    {
        $query = Zone::withCount(['stations', 'animaux', 'alertes' => function ($q) {
            $q->whereNotIn('statut', ['resolue', 'ignoree']);
        }]);

        if ($request->filled('parc')) {
            $query->where('parc_naturel', $request->parc);
        }

        if ($request->filled('protection')) {
            $query->where('niveau_protection', $request->protection);
        }

        if ($request->filled('ecosysteme')) {
            $query->where('type_ecosysteme', $request->ecosysteme);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('parc_naturel', 'like', "%{$search}%");
            });
        }

        $zones = $query->orderBy('parc_naturel')->orderBy('nom')->paginate(12)->withQueryString();

        $stats = [
            'total' => Zone::count(),
            'superficie_totale' => Zone::sum('superficie_km2'),
            'parcs' => Zone::distinct()->count('parc_naturel'),
            'alertes_actives' => Alerte::whereNotIn('statut', ['resolue', 'ignoree'])->count(),
        ];

        $parcs = Zone::distinct()->pluck('parc_naturel');

        return view('zones.index', compact('zones', 'stats', 'parcs'));
    }

    public function show(Zone $zone)
    {
        $zone->load(['stations', 'animaux', 'alertes' => function ($q) {
            $q->latest('date_detection')->limit(10);
        }]);

        // Dernières mesures par station
        $mesuresRecentes = [];
        foreach ($zone->stations as $station) {
            $mesure = $station->mesures()->latest('date_mesure')->first();
            if ($mesure) {
                $mesuresRecentes[$station->id] = $mesure;
            }
        }

        return view('zones.show', compact('zone', 'mesuresRecentes'));
    }

    /**
     * Supprime une zone.
     */
    public function destroy(Zone $zone)
    {
        $zone->delete();
        return redirect()->route('zones.index')->with('success', 'Zone supprimée avec succès.');
    }
}
