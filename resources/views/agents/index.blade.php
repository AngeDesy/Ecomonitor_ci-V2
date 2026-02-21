@extends('layouts.app')

@section('title', 'Agents')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"> Agents de Terrain</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestion du personnel de surveillance et intervention</p>
        </div>
        <button onclick="document.getElementById('filtres').classList.toggle('hidden')"
            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
            <i class="fas fa-filter mr-2"></i>Filtres
        </button>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</span>
                <span class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-primary-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Total agents</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-green-600">{{ $stats['actifs'] }}</span>
                <span class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-check text-green-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Actifs</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-blue-600">{{ $stats['terrain'] }}</span>
                <span class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-hiking text-blue-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Gardes terrain</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-orange-600">{{ $stats['en_mission'] }}</span>
                <span class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-running text-orange-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">En mission</p>
        </div>
    </div>

    <!-- Filtres -->
    <div id="filtres" class="hidden bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                <input type="text" name="recherche" value="{{ request('recherche') }}"
                    placeholder="Nom, matricule, email..."
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rôle</label>
                <select name="role" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="garde_forestier" {{ request('role') === 'garde_forestier' ? 'selected' : '' }}>Garde forestier</option>
                    <option value="technicien" {{ request('role') === 'technicien' ? 'selected' : '' }}>Technicien</option>
                    <option value="superviseur" {{ request('role') === 'superviseur' ? 'selected' : '' }}>Superviseur</option>
                    <option value="coordinateur" {{ request('role') === 'coordinateur' ? 'selected' : '' }}>Coordinateur</option>
                    <option value="veterinaire" {{ request('role') === 'veterinaire' ? 'selected' : '' }}>Vétérinaire</option>
                    <option value="chercheur" {{ request('role') === 'chercheur' ? 'selected' : '' }}>Chercheur</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Zone</label>
                <select name="zone_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Toutes</option>
                    @foreach($zones as $zone)
                    <option value="{{ $zone->id }}" {{ request('zone_id') == $zone->id ? 'selected' : '' }}>{{ $zone->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-search mr-1"></i> Filtrer
                </button>
                <a href="{{ route('agents.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des agents -->
    @if($agents->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center border border-gray-200 dark:border-gray-700">
        <i class="fas fa-users text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Aucun agent</h3>
        <p class="text-gray-600 dark:text-gray-400">Aucun agent ne correspond à vos critères.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($agents as $agent)
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white text-xl font-bold">
                        {{ strtoupper(substr($agent->prenom, 0, 1) . substr($agent->nom, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                {{ $agent->prenom }} {{ $agent->nom }}
                            </h3>
                            @if($agent->statut === 'mission')
                            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse" title="En mission"></span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $agent->matricule }}</p>
                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($agent->role === 'coordinateur') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400
                                    @elseif($agent->role === 'superviseur') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                    @elseif($agent->role === 'technicien') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                    @elseif($agent->role === 'veterinaire') bg-pink-100 text-pink-800 dark:bg-pink-900/30 dark:text-pink-400
                                    @elseif($agent->role === 'chercheur') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400
                                    @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $agent->role)) }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-sm">
                    @if($agent->zonePrincipale)
                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                        <i class="fas fa-map-marker-alt w-5"></i>
                        <span>{{ $agent->zonePrincipale->nom }}</span>
                    </div>
                    @endif
                    @if($agent->telephone)
                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                        <i class="fas fa-phone w-5"></i>
                        <span>{{ $agent->telephone }}</span>
                    </div>
                    @endif
                    @if($agent->user)
                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                        <i class="fas fa-envelope w-5"></i>
                        <span class="truncate">{{ $agent->user->email }}</span>
                    </div>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($agent->statut === 'actif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                @elseif($agent->statut === 'conge') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                @elseif($agent->statut === 'mission') bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400
                                @elseif($agent->statut === 'formation') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400
                                @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                        {{ ucfirst($agent->statut) }}
                    </span>
                    <a href="{{ route('agents.show', $agent) }}" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 text-sm font-medium">
                        Voir profil <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $agents->links() }}
    </div>
    @endif
</div>
@endsection