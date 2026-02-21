<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentApiController extends Controller
{
    /**
     * Liste des agents
     */
    public function index(Request $request)
    {
        $query = Agent::with(['zonePrincipale:id,nom', 'user:id,name,email']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_principale_id', $request->zone_id);
        }

        if ($request->filled('disponible_urgence')) {
            $query->where('disponible_urgence', true)->where('statut', 'actif');
        }

        $agents = $query->orderBy('nom')->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $agents
        ]);
    }

    /**
     * Détail d'un agent
     */
    public function show(Agent $agent)
    {
        $agent->load(['zonePrincipale', 'user', 'alertesAssignees' => function ($q) {
            $q->whereIn('statut', ['nouvelle', 'en_cours', 'vue'])
                ->orderBy('date_detection', 'desc')
                ->limit(10);
        }]);

        return response()->json([
            'success' => true,
            'data' => $agent
        ]);
    }

    /**
     * Mettre à jour la position d'un agent (depuis l'app mobile)
     */
    public function updatePosition(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $agent = $request->user()->agent;

        if (!$agent) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun profil agent associé à cet utilisateur'
            ], 404);
        }

        $agent->mettreAJourPosition($request->latitude, $request->longitude);

        return response()->json([
            'success' => true,
            'message' => 'Position mise à jour',
            'data' => [
                'latitude' => $agent->derniere_latitude,
                'longitude' => $agent->derniere_longitude,
                'date' => $agent->derniere_position_at,
            ]
        ]);
    }

    /**
     * Activer/désactiver la localisation
     */
    public function toggleLocalisation(Request $request)
    {
        $agent = $request->user()->agent;

        if (!$agent) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun profil agent associé'
            ], 404);
        }

        $agent->update([
            'localisation_active' => !$agent->localisation_active
        ]);

        return response()->json([
            'success' => true,
            'message' => $agent->localisation_active ? 'Localisation activée' : 'Localisation désactivée',
            'data' => ['localisation_active' => $agent->localisation_active]
        ]);
    }

    /**
     * Positions de tous les agents (pour superviseurs)
     */
    public function positionsAgents()
    {
        $agents = Agent::where('localisation_active', true)
            ->whereNotNull('derniere_latitude')
            ->whereNotNull('derniere_longitude')
            ->select('id', 'nom', 'prenom', 'role', 'derniere_latitude', 'derniere_longitude', 'derniere_position_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $agents
        ]);
    }
}
