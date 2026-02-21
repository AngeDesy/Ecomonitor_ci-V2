@extends('layouts.app')

@section('title', 'Alertes')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <!-- <h1 class="text-2xl font-bold text-gray-900 dark:text-white">🚨 Gestion des Alertes</h1>
            <p class="text-gray-600 dark:text-gray-400">Surveillance et traitement des alertes environnementales</p> -->
        </div>
        <div class="flex gap-2">
            <button onclick="document.getElementById('filtres').classList.toggle('hidden')"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                <i class="fas fa-filter mr-2"></i>Filtres
            </button>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</span>
                <span class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                    <i class="fas fa-bell text-gray-600 dark:text-gray-400"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Total alertes</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-blue-600">{{ $stats['nouvelles'] }}</span>
                <span class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-plus-circle text-blue-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Nouvelles</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-yellow-600">{{ $stats['en_cours'] }}</span>
                <span class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">En cours</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-red-600">{{ $stats['critiques'] }}</span>
                <span class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Critiques actives</p>
        </div>
    </div>

    <!-- Filtres (masqués par défaut) -->
    <div id="filtres" class="hidden bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                <input type="text" name="recherche" value="{{ request('recherche') }}"
                    placeholder="Titre, description..."
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                <select name="statut" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="nouvelle" {{ request('statut') === 'nouvelle' ? 'selected' : '' }}>Nouvelle</option>
                    <option value="vue" {{ request('statut') === 'vue' ? 'selected' : '' }}>Vue</option>
                    <option value="en_cours" {{ request('statut') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="resolue" {{ request('statut') === 'resolue' ? 'selected' : '' }}>Résolue</option>
                    <option value="ignoree" {{ request('statut') === 'ignoree' ? 'selected' : '' }}>Ignorée</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Niveau</label>
                <select name="niveau" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="info" {{ request('niveau') === 'info' ? 'selected' : '' }}>Info</option>
                    <option value="attention" {{ request('niveau') === 'attention' ? 'selected' : '' }}>Attention</option>
                    <option value="alerte" {{ request('niveau') === 'alerte' ? 'selected' : '' }}>Alerte</option>
                    <option value="critique" {{ request('niveau') === 'critique' ? 'selected' : '' }}>Critique</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                <select name="type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="environnementale" {{ request('type') === 'environnementale' ? 'selected' : '' }}>Environnementale</option>
                    <option value="animale" {{ request('type') === 'animale' ? 'selected' : '' }}>Animale</option>
                    <option value="securite" {{ request('type') === 'securite' ? 'selected' : '' }}>Sécurité</option>
                    <option value="equipement" {{ request('type') === 'equipement' ? 'selected' : '' }}>Équipement</option>
                    <option value="meteo" {{ request('type') === 'meteo' ? 'selected' : '' }}>Météo</option>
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
                <a href="{{ route('alertes.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des alertes -->
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        @if($alertes->isEmpty())
        <div class="p-12 text-center">
            <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Aucune alerte</h3>
            <p class="text-gray-600 dark:text-gray-400">Aucune alerte ne correspond à vos critères de recherche.</p>
        </div>
        @else
        <div class="overflow-x-auto rounded-xl shadow-sm">
            <table class="w-full min-w-[800px] text-sm text-gray-900 dark:text-white">
                <thead class="bg-gray-100 dark:bg-gray-700/80 sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Alerte</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Niveau</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Zone / Source</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 dark:text-gray-200 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($alertes as $alerte)
                    <tr class="transition hover:bg-primary-50/40 dark:hover:bg-primary-900/10 {{ $loop->even ? 'bg-gray-50 dark:bg-gray-800/60' : 'bg-white dark:bg-gray-900/40' }} {{ $alerte->statut === 'nouvelle' ? 'ring-2 ring-primary-200 dark:ring-primary-900/30' : '' }}">
                        <td class="px-4 py-4 align-top">
                            <div class="flex items-start gap-3">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('alertes.show', $alerte) }}" class="font-semibold text-gray-900 dark:text-white hover:text-primary-600 dark:hover:text-primary-400 block truncate text-base">
                                        {{ $alerte->titre }}
                                    </a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-md mt-0.5">{{ Str::limit($alerte->description, 80) }}</p>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $alerte->code_alerte }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 align-top">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold shadow-sm
                                @if($alerte->type === 'environnementale') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300
                                @elseif($alerte->type === 'animale') bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300
                                @elseif($alerte->type === 'securite') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300
                                @elseif($alerte->type === 'equipement') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                @else bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 @endif">
                                {{ ucfirst($alerte->type) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 align-top">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-bold shadow-sm
                                @if($alerte->niveau === 'critique') bg-red-600 text-white
                                @elseif($alerte->niveau === 'alerte') bg-orange-500 text-white
                                @elseif($alerte->niveau === 'attention') bg-yellow-500 text-white
                                @else bg-blue-500 text-white @endif">
                                {{ strtoupper($alerte->niveau) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 align-top">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold shadow-sm
                                @if($alerte->statut === 'nouvelle') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                @elseif($alerte->statut === 'vue') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300
                                @elseif($alerte->statut === 'en_cours') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                @elseif($alerte->statut === 'resolue') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300
                                @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                @if($alerte->statut === 'nouvelle') <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse mr-1"></span> @endif
                                {{ ucfirst(str_replace('_', ' ', $alerte->statut)) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 align-top">
                            <div class="text-sm">
                                @if($alerte->zone)
                                <span class="font-medium text-gray-900 dark:text-white">{{ $alerte->zone->nom }}</span>
                                @endif
                                @if($alerte->station)
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-broadcast-tower mr-1"></i>{{ $alerte->station->nom }}
                                </div>
                                @endif
                                @if($alerte->animal)
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $alerte->animal->nom ?? $alerte->animal->espece }}
                                </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 align-top whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white font-semibold">
                                {{ $alerte->date_detection->format('d/m/Y') }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $alerte->date_detection->format('H:i') }}
                                <span class="text-gray-400">·</span>
                                {{ $alerte->date_detection->diffForHumans() }}
                            </div>
                        </td>
                        <td class="px-4 py-4 text-right align-top">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('alertes.show', $alerte) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800/40 font-semibold text-xs shadow-sm transition"
                                    title="Voir détails">
                                    <i class="fas fa-eye mr-1"></i> Détails
                                </a>
                                @if($alerte->latitude && $alerte->longitude)
                                <a href="{{ route('carte') }}?lat={{ $alerte->latitude }}&lng={{ $alerte->longitude }}&zoom=14"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 hover:bg-green-100 dark:hover:bg-green-800/40 font-semibold text-xs shadow-sm transition"
                                    title="Voir sur la carte">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Carte
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $alertes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection