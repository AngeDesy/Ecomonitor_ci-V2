<?php

namespace App\Http\Controllers;

use App\Models\SeuilAlerte;
use Illuminate\Http\Request;

class SeuilAlerteController extends Controller
{
    public function index(Request $request)
    {
        $query = SeuilAlerte::query();

        if ($request->filled('actif')) {
            $query->where('actif', $request->actif === '1');
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('parametre', 'like', "%{$search}%");
            });
        }

        $seuils = $query->orderBy('nom')->paginate(15)->withQueryString();

        $stats = [
            'total' => SeuilAlerte::count(),
            'actifs' => SeuilAlerte::where('actif', true)->count(),
        ];

        return view('seuils.index', compact('seuils', 'stats'));
    }

    public function edit(SeuilAlerte $seuil)
    {
        return view('seuils.edit', compact('seuil'));
    }

    public function update(Request $request, SeuilAlerte $seuil)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'seuil_info_min' => 'nullable|numeric',
            'seuil_info_max' => 'nullable|numeric',
            'seuil_attention_min' => 'nullable|numeric',
            'seuil_attention_max' => 'nullable|numeric',
            'seuil_alerte_min' => 'nullable|numeric',
            'seuil_alerte_max' => 'nullable|numeric',
            'seuil_critique_min' => 'nullable|numeric',
            'seuil_critique_max' => 'nullable|numeric',
            'description' => 'nullable|string',
            'actions_recommandees' => 'nullable|string',
            'actif' => 'boolean',
        ]);

        $seuil->update($validated);

        return redirect()->route('seuils.index')->with('success', 'Seuil mis à jour avec succès.');
    }

    public function toggleActif(SeuilAlerte $seuil)
    {
        $seuil->update(['actif' => !$seuil->actif]);

        return back()->with('success', 'Statut du seuil modifié.');
    }
}
