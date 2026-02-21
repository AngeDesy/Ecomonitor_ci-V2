<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\Zone;
use App\Models\Mesure;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $query = Station::with(['zone', 'mesures' => function ($q) {
            $q->latest('date_mesure')->limit(1);
        }]);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('type')) {
            $query->where('type_station', $request->type);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('code_station', 'like', "%{$search}%");
            });
        }

        $stations = $query->orderBy('nom')->paginate(12)->withQueryString();

        $stats = [
            'total' => Station::count(),
            'actives' => Station::where('statut', 'actif')->count(),
            'maintenance' => Station::where('statut', 'maintenance')->count(),
            'batterie_faible' => Station::where('niveau_batterie', '<', 20)->where('niveau_batterie', '>', 0)->count(),
        ];

        $zones = Zone::orderBy('nom')->get();

        return view('stations.index', compact('stations', 'stats', 'zones'));
    }

    public function show(Station $station)
    {
        $station->load(['zone', 'alertes' => function ($q) {
            $q->latest('date_detection')->limit(10);
        }]);

        // Mesures des dernières 24h
        $mesures = $station->mesures()
            ->where('date_mesure', '>=', now()->subHours(24))
            ->orderBy('date_mesure')
            ->get();

        // Préparer les données pour les graphiques
        $chartData = [
            'labels' => $mesures->pluck('date_mesure')->map(fn($d) => $d->format('H:i'))->toArray(),
            'temperature' => $mesures->pluck('temperature_air')->toArray(),
            'humidite' => $mesures->pluck('humidite_air')->toArray(),
            'pm25' => $mesures->pluck('pm25')->toArray(),
        ];

        return view('stations.show', compact('station', 'mesures', 'chartData'));
    }
}
