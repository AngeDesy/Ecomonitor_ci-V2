<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Zone;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $query = Agent::with(['zonePrincipale', 'user']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_principale_id', $request->zone_id);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        $agents = $query->orderBy('nom')->paginate(12)->withQueryString();

        $stats = [
            'total' => Agent::count(),
            'actifs' => Agent::where('statut', 'actif')->count(),
            'terrain' => Agent::where('statut', 'actif')->where('role', 'garde_forestier')->count(),
            'en_mission' => Agent::where('statut', 'mission')->count(),
        ];

        $zones = Zone::orderBy('nom')->get();

        return view('agents.index', compact('agents', 'stats', 'zones'));
    }

    public function show(Agent $agent)
    {
        $agent->load(['zonePrincipale', 'user', 'alertesAssignees' => function ($q) {
            $q->latest('date_detection')->limit(10);
        }]);

        return view('agents.show', compact('agent'));
    }
}
