@extends('layouts.app')

@section('title', 'Animaux')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Suivi des Animaux</h1>
            <p class="text-gray-600 dark:text-gray-400">Surveillance GPS et comportementale de la faune</p>
        </div>
        <div class="flex gap-2">
            <button onclick="document.getElementById('filtres').classList.toggle('hidden')"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                <i class="fas fa-filter mr-2"></i>Filtres
            </button>
            <a href="{{ route('carte') }}" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                <i class="fas fa-map mr-2"></i>Carte
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</span>
                <span class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-paw text-amber-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Total animaux</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-green-600">{{ $stats['suivi_actif'] }}</span>
                <span class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-satellite-dish text-green-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Suivi actif</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-red-600">{{ $stats['en_danger'] }}</span>
                <span class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Espèces menacées</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-orange-600">{{ $stats['batterie_faible'] }}</span>
                <span class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-battery-quarter text-orange-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Batterie faible</p>
        </div>
    </div>

    <!-- Filtres -->
    <div id="filtres" class="hidden bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                <input type="text" name="recherche" value="{{ request('recherche') }}"
                    placeholder="Nom, espèce, ID..."
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Espèce</label>
                <select name="espece" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Toutes</option>
                    @foreach($especes as $espece)
                    <option value="{{ $espece }}" {{ request('espece') === $espece ? 'selected' : '' }}>{{ $espece }}</option>
                    @endforeach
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
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Conservation</label>
                <select name="conservation" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="CR" {{ request('conservation') === 'CR' ? 'selected' : '' }}>CR - Critique</option>
                    <option value="EN" {{ request('conservation') === 'EN' ? 'selected' : '' }}>EN - En danger</option>
                    <option value="VU" {{ request('conservation') === 'VU' ? 'selected' : '' }}>VU - Vulnérable</option>
                    <option value="NT" {{ request('conservation') === 'NT' ? 'selected' : '' }}>NT - Quasi menacé</option>
                    <option value="LC" {{ request('conservation') === 'LC' ? 'selected' : '' }}>LC - Préoccupation mineure</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-search mr-1"></i> Filtrer
                </button>
                <a href="{{ route('animaux.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Grille des animaux -->
    @if($animaux->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center border border-gray-200 dark:border-gray-700">
        <i class="fas fa-paw text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Aucun animal</h3>
        <p class="text-gray-600 dark:text-gray-400">Aucun animal ne correspond à vos critères.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($animaux as $animal)
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition">
            <!-- En-tête -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center text-3xl">
                            <!-- Icône d'espèce supprimée -->
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                {{ $animal->nom ?? 'Sans nom' }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $animal->espece }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $animal->identifiant_unique }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-2 py-1 rounded-full text-xs font-bold
                                    @if($animal->statut_conservation === 'CR') bg-red-600 text-white
                                    @elseif($animal->statut_conservation === 'EN') bg-orange-500 text-white
                                    @elseif($animal->statut_conservation === 'VU') bg-yellow-500 text-white
                                    @else bg-green-500 text-white @endif">
                            {{ $animal->statut_conservation }}
                        </span>
                        @if($animal->sexe)
                        <span class="text-lg">{{ $animal->sexe === 'male' ? '♂️' : '♀️' }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Infos -->
            <div class="p-4">
                <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                    @if($animal->age_estime_annees)
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Âge:</span>
                        <span class="text-gray-900 dark:text-white font-medium ml-1">{{ $animal->age_estime_annees }} ans</span>
                    </div>
                    @endif
                    @if($animal->poids_kg)
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Poids:</span>
                        <span class="text-gray-900 dark:text-white font-medium ml-1">{{ number_format($animal->poids_kg) }} kg</span>
                    </div>
                    @endif
                </div>

                @if($animal->zonePrincipale)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $animal->zonePrincipale->nom }}
                </p>
                @endif

                <!-- Dernière position -->
                @php $dernierePos = $animal->positions->first(); @endphp
                @if($dernierePos)
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3 mb-3">
                    <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                        <span>Dernière position</span>
                        <span>{{ $dernierePos->date_position->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($dernierePos->hors_zone_habituelle)
                        <span class="px-2 py-0.5 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded text-xs">
                            Hors zone
                        </span>
                        @endif
                        @if($dernierePos->activite)
                        <span class="text-sm text-gray-700 dark:text-gray-300 capitalize">{{ $dernierePos->activite }}</span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Traceur -->
                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <div class="flex items-center gap-1">
                        <i class="fas fa-{{ $animal->type_traceur === 'collier_gps' ? 'satellite' : 'microchip' }}"></i>
                        <span>{{ str_replace('_', ' ', $animal->type_traceur) }}</span>
                    </div>
                    @if($animal->batterie_traceur_pct !== null)
                    <div class="flex items-center gap-1 {{ $animal->batterie_traceur_pct < 20 ? 'text-red-600' : '' }}">
                        <i class="fas fa-battery-{{ $animal->batterie_traceur_pct > 75 ? 'full' : ($animal->batterie_traceur_pct > 25 ? 'half' : 'quarter') }}"></i>
                        <span>{{ $animal->batterie_traceur_pct }}%</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700/30 border-t border-gray-200 dark:border-gray-700 flex justify-between">
                <a href="{{ route('animaux.show', $animal) }}" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 text-sm font-medium">
                    <i class="fas fa-eye mr-1"></i>Détails
                </a>
                @if($dernierePos)
                <a href="{{ route('carte') }}?lat={{ $dernierePos->latitude }}&lng={{ $dernierePos->longitude }}&zoom=15" class="text-gray-600 hover:text-gray-800 dark:text-gray-400 text-sm">
                    <i class="fas fa-map-marker-alt mr-1"></i>Localiser
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $animaux->links() }}
    </div>
    @endif
</div>
@endsection