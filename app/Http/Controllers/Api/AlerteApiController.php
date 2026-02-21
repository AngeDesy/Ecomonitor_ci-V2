<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alerte;
use Illuminate\Http\Request;

class AlerteApiController extends Controller
{
    /**
     * Liste des alertes avec filtres
     */
    public function index(Request $request)
    {
        $query = Alerte::with(['station:id,nom', 'animal:id,nom', 'zone:id,nom', 'agentAssigne:id,nom,prenom']);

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

        if ($request->filled('non_lues')) {
            $query->where('statut', 'nouvelle');
        }

        $alertes = $query->orderBy('date_detection', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $alertes
        ]);
    }

    /**
     * Détail d'une alerte
     */
    public function show(Alerte $alerte)
    {
        $alerte->load([
            'station',
            'animal.positions' => fn($q) => $q->latest()->limit(10),
            'zone',
            'agentAssigne',
            'mesure',
            'seuilAlerte'
        ]);

        return response()->json([
            'success' => true,
            'data' => $alerte
        ]);
    }

    /**
     * Marquer une alerte comme vue
     */
    public function marquerVue(Alerte $alerte)
    {
        if ($alerte->statut === 'nouvelle') {
            $alerte->update(['statut' => 'vue']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Alerte marquée comme vue',
            'data' => $alerte
        ]);
    }

    /**
     * Mettre à jour le statut d'une alerte
     */
    public function updateStatut(Request $request, Alerte $alerte)
    {
        $request->validate([
            'statut' => 'required|in:nouvelle,vue,en_cours,resolue,fermee,fausse_alerte',
            'commentaire' => 'nullable|string',
        ]);

        $data = ['statut' => $request->statut];

        if ($request->statut === 'en_cours') {
            $data['date_prise_en_charge'] = now();
            $data['agent_assigne_id'] = $request->user()->agent?->id;
        }

        if (in_array($request->statut, ['resolue', 'fermee', 'fausse_alerte'])) {
            $data['date_resolution'] = now();
        }

        $alerte->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour',
            'data' => $alerte->fresh()
        ]);
    }

    /**
     * Statistiques des alertes
     */
    public function stats()
    {
        $stats = [
            'total' => Alerte::count(),
            'par_statut' => [
                'nouvelles' => Alerte::where('statut', 'nouvelle')->count(),
                'vues' => Alerte::where('statut', 'vue')->count(),
                'en_cours' => Alerte::where('statut', 'en_cours')->count(),
                'resolues' => Alerte::where('statut', 'resolue')->count(),
            ],
            'par_niveau' => [
                'critique' => Alerte::where('niveau', 'critique')->count(),
                'alerte' => Alerte::where('niveau', 'alerte')->count(),
                'attention' => Alerte::where('niveau', 'attention')->count(),
                'info' => Alerte::where('niveau', 'info')->count(),
            ],
            'par_type' => Alerte::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'aujourd_hui' => Alerte::whereDate('date_detection', today())->count(),
            'cette_semaine' => Alerte::where('date_detection', '>=', now()->startOfWeek())->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
