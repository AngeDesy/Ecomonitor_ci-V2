<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Zone;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    public function index(Request $request)
    {
        $query = Alerte::with(['zone', 'station', 'animal']);

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_detection', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_detection', '<=', $request->date_fin);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('code_alerte', 'like', "%{$search}%");
            });
        }

        // Tri
        $orderBy = $request->get('tri', 'date_detection');
        $orderDir = $request->get('ordre', 'desc');
        $query->orderBy($orderBy, $orderDir);

        $alertes = $query->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Alerte::count(),
            'nouvelles' => Alerte::where('statut', 'nouvelle')->count(),
            'en_cours' => Alerte::where('statut', 'en_cours')->count(),
            'critiques' => Alerte::where('niveau', 'critique')->where('statut', '!=', 'resolue')->count(),
        ];

        $zones = Zone::orderBy('nom')->get();

        return view('alertes.index', compact('alertes', 'stats', 'zones'));
    }

    public function show(Alerte $alerte)
    {
        $alerte->load(['zone', 'station.mesures' => function ($q) {
            $q->latest('date_mesure')->limit(10);
        }, 'animal.positions' => function ($q) {
            $q->latest('date_position')->limit(10);
        }, 'notifications']);

        // Alertes similaires
        $alertesSimilaires = Alerte::where('id', '!=', $alerte->id)
            ->where(function ($q) use ($alerte) {
                $q->where('type', $alerte->type)
                    ->orWhere('station_id', $alerte->station_id)
                    ->orWhere('zone_id', $alerte->zone_id);
            })
            ->latest('date_detection')
            ->limit(5)
            ->get();

        return view('alertes.show', compact('alerte', 'alertesSimilaires'));
    }

    public function updateStatut(Request $request, Alerte $alerte)
    {
        $request->validate([
            'statut' => 'required|in:nouvelle,vue,en_cours,resolue,ignoree',
            'rapport_resolution' => 'nullable|string|max:2000',
        ]);

        $alerte->statut = $request->statut;

        if ($request->statut === 'resolue') {
            $alerte->date_resolution = now();
            $alerte->rapport_resolution = $request->rapport_resolution;
        }

        $alerte->save();

        return back()->with('success', 'Statut de l\'alerte mis à jour.');
    }

    public function marquerVue(Request $request)
    {
        $ids = $request->input('ids', []);

        Alerte::whereIn('id', $ids)
            ->where('statut', 'nouvelle')
            ->update(['statut' => 'vue']);

        return back()->with('success', count($ids) . ' alerte(s) marquée(s) comme vue(s).');
    }
}
