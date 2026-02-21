@extends('layouts.app')

@section('title', $alerte->titre)

@section('content')
<div class="space-y-6">
    <!-- En-tête avec navigation -->
    <div class="flex items-center gap-4">
        <a href="{{ route('alertes.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                    @if($alerte->niveau === 'critique') bg-red-600 text-white
                    @elseif($alerte->niveau === 'alerte') bg-orange-500 text-white
                    @elseif($alerte->niveau === 'attention') bg-yellow-500 text-white
                    @else bg-blue-500 text-white @endif">
                    {{ strtoupper($alerte->niveau) }}
                </span>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $alerte->titre }}</h1>
            </div>
            <p class="text-gray-500 dark:text-gray-400 mt-1">
                <span class="font-mono text-sm">{{ $alerte->code_alerte }}</span>
                <span class="mx-2">•</span>
                Détectée {{ $alerte->date_detection->diffForHumans() }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne principale -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Détails de l'alerte -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Description</h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $alerte->description }}</p>

                    @if($alerte->parametre_concerne)
                    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Données du déclenchement</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Paramètre</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $alerte->parametre_concerne }}</p>
                            </div>
                            @if($alerte->valeur_declencheur)
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Valeur mesurée</span>
                                <p class="font-medium text-red-600 dark:text-red-400 text-lg">{{ $alerte->valeur_declencheur }}</p>
                            </div>
                            @endif
                            @if($alerte->seuil_depasse)
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Seuil dépassé</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $alerte->seuil_depasse }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($alerte->score_confiance_ia)
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Confiance IA:</span>
                        <div class="flex-1 max-w-xs bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $alerte->score_confiance_ia }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $alerte->score_confiance_ia }}%</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Carte de localisation -->
            @if($alerte->latitude && $alerte->longitude)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Localisation</h2>
                </div>
                <div id="map-alerte" class="h-80"></div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/50">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            {{ number_format($alerte->latitude, 6) }}, {{ number_format($alerte->longitude, 6) }}
                        </span>
                        <a href="{{ route('carte') }}?lat={{ $alerte->latitude }}&lng={{ $alerte->longitude }}&zoom=15"
                            class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                            Ouvrir la carte complète <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Station associée -->
            @if($alerte->station)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        <i class="fas fa-broadcast-tower mr-2 text-primary-600"></i>Station associée
                    </h2>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">{{ $alerte->station->nom }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $alerte->station->code_station }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($alerte->station->statut === 'actif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                @elseif($alerte->station->statut === 'maintenance') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                            {{ ucfirst($alerte->station->statut) }}
                        </span>
                    </div>

                    @if($alerte->station->mesures->isNotEmpty())
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Dernières mesures</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @php $derniereMesure = $alerte->station->mesures->first(); @endphp
                            @if($derniereMesure->temperature_air)
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg text-center">
                                <span class="text-2xl">🌡️</span>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($derniereMesure->temperature_air, 1) }}°C</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Température</p>
                            </div>
                            @endif
                            @if($derniereMesure->humidite_air)
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg text-center">
                                <span class="text-2xl">💧</span>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($derniereMesure->humidite_air, 0) }}%</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Humidité</p>
                            </div>
                            @endif
                            @if($derniereMesure->pm25)
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg text-center">
                                <span class="text-2xl">🌫️</span>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($derniereMesure->pm25, 1) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">PM2.5</p>
                            </div>
                            @endif
                            @if($derniereMesure->vitesse_vent)
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg text-center">
                                <span class="text-2xl">💨</span>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($derniereMesure->vitesse_vent, 1) }} km/h</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Vent</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Animal associé -->
            @if($alerte->animal)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        <i class="fas fa-paw mr-2 text-amber-600"></i>Animal concerné
                    </h2>
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center text-3xl">
                            <!-- Icon animal supprimée -->
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white text-lg">
                                {{ $alerte->animal->nom ?? $alerte->animal->espece }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $alerte->animal->espece }} • {{ $alerte->animal->identifiant_unique }}</p>
                            <div class="flex items-center gap-4 mt-1 text-xs text-gray-500 dark:text-gray-400">
                                @if($alerte->animal->sexe)
                                <span>{{ $alerte->animal->sexe === 'male' ? '♂ Mâle' : '♀ Femelle' }}</span>
                                @endif
                                @if($alerte->animal->age_estime_annees)
                                <span>{{ $alerte->animal->age_estime_annees }} ans</span>
                                @endif
                                @if($alerte->animal->batterie_traceur_pct !== null)
                                <span class="{{ $alerte->animal->batterie_traceur_pct < 20 ? 'text-red-600' : '' }}">
                                    <i class="fas fa-battery-{{ $alerte->animal->batterie_traceur_pct > 75 ? 'full' : ($alerte->animal->batterie_traceur_pct > 25 ? 'half' : 'quarter') }}"></i>
                                    {{ $alerte->animal->batterie_traceur_pct }}%
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Rapport de résolution -->
            @if($alerte->statut === 'resolue' && $alerte->rapport_resolution)
            <div class="bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800 overflow-hidden">
                <div class="p-4 border-b border-green-200 dark:border-green-800">
                    <h2 class="text-lg font-semibold text-green-800 dark:text-green-400">
                        <i class="fas fa-check-circle mr-2"></i>Rapport de résolution
                    </h2>
                </div>
                <div class="p-4">
                    <p class="text-green-800 dark:text-green-300">{{ $alerte->rapport_resolution }}</p>
                    @if($alerte->date_resolution)
                    <p class="mt-2 text-sm text-green-600 dark:text-green-500">
                        Résolue le {{ $alerte->date_resolution->format('d/m/Y à H:i') }}
                    </p>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Colonne latérale -->
        <div class="space-y-6">
            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Actions</h2>
                </div>
                <div class="p-4 space-y-3">
                    <form action="{{ route('alertes.update-statut', $alerte) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Changer le statut</label>
                            <select name="statut" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="nouvelle" {{ $alerte->statut === 'nouvelle' ? 'selected' : '' }}>Nouvelle</option>
                                <option value="vue" {{ $alerte->statut === 'vue' ? 'selected' : '' }}>Vue</option>
                                <option value="en_cours" {{ $alerte->statut === 'en_cours' ? 'selected' : '' }}>En cours de traitement</option>
                                <option value="resolue" {{ $alerte->statut === 'resolue' ? 'selected' : '' }}>Résolue</option>
                                <option value="ignoree" {{ $alerte->statut === 'ignoree' ? 'selected' : '' }}>Ignorée</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rapport (si résolu)</label>
                            <textarea name="rapport_resolution" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                placeholder="Décrivez comment l'alerte a été résolue...">{{ $alerte->rapport_resolution }}</textarea>
                        </div>

                        <button type="submit" class="w-full px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                            <i class="fas fa-save mr-2"></i>Mettre à jour
                        </button>
                    </form>
                </div>
            </div>

            <!-- Informations -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Informations</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Type</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ $alerte->type }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Source de détection</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $alerte->source_detection) }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de détection</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $alerte->date_detection->format('d/m/Y à H:i:s') }}</p>
                    </div>
                    @if($alerte->zone)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Zone</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $alerte->zone->nom }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $alerte->zone->parc_naturel }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Alertes similaires -->
            @if($alertesSimilaires->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Alertes similaires</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($alertesSimilaires as $similar)
                    <a href="{{ route('alertes.show', $similar) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-2 h-2 rounded-full
                                        @if($similar->niveau === 'critique') bg-red-500
                                        @elseif($similar->niveau === 'alerte') bg-orange-500
                                        @elseif($similar->niveau === 'attention') bg-yellow-500
                                        @else bg-blue-500 @endif"></span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ Str::limit($similar->titre, 35) }}</span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $similar->date_detection->diffForHumans() }}</p>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@if($alerte->latitude && $alerte->longitude)
@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('map-alerte').setView([{
            {
                $alerte - > latitude
            }
        }, {
            {
                $alerte - > longitude
            }
        }], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        const icon = L.divIcon({
            html: `<div class="w-8 h-8 rounded-full bg-{{ $alerte->niveau === 'critique' ? 'red' : ($alerte->niveau === 'alerte' ? 'orange' : 'yellow') }}-500 border-4 border-white shadow-lg flex items-center justify-center animate-pulse">
            <i class="fas fa-exclamation text-white text-sm"></i>
        </div>`,
            className: 'custom-marker',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });

        L.marker([{
                {
                    $alerte - > latitude
                }
            }, {
                {
                    $alerte - > longitude
                }
            }], {
                icon: icon
            })
            .addTo(map)
            .bindPopup(`<strong>{{ $alerte->titre }}</strong><br>{{ $alerte->date_detection->format('d/m/Y H:i') }}`);
    });
</script>
@endpush
@endif
@endsection