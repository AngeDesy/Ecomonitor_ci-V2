@extends('layouts.app')

@section('title', $zone->nom)

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex items-center gap-4">
        <a href="{{ route('zones.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $zone->nom }}</h1>
                <span class="px-3 py-1 rounded-full text-sm font-medium
                    @if($zone->niveau_protection === 'strict') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                    @elseif($zone->niveau_protection === 'modere') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                    @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif">
                    Protection {{ $zone->niveau_protection }}
                </span>
            </div>
            <p class="text-gray-500 dark:text-gray-400">
                {{ $zone->parc_naturel }}
                <span class="mx-2">•</span>
                <span class="font-mono text-sm">{{ $zone->code }}</span>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne principale -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Carte de la zone -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📍 Carte de la zone</h2>
                </div>
                <div id="map-zone" class="h-96"></div>
            </div>

            <!-- Stations de la zone -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📡 Stations ({{ $zone->stations->count() }})</h2>
                    <a href="{{ route('stations.index') }}?zone_id={{ $zone->id }}" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                        Voir toutes <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                @if($zone->stations->isEmpty())
                <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                    Aucune station dans cette zone
                </div>
                @else
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($zone->stations as $station)
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-lg
                                            @if($station->statut === 'actif') bg-green-100 dark:bg-green-900/30
                                            @else bg-yellow-100 dark:bg-yellow-900/30 @endif">
                                    📡
                                </div>
                                <div>
                                    <a href="{{ route('stations.show', $station) }}" class="font-medium text-gray-900 dark:text-white hover:text-primary-600">
                                        {{ $station->nom }}
                                    </a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $station->code_station }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                @if(isset($mesuresRecentes[$station->id]))
                                @php $m = $mesuresRecentes[$station->id]; @endphp
                                <div class="flex items-center gap-3 text-sm">
                                    @if($m->temperature_air)
                                    <span>🌡️ {{ number_format($m->temperature_air, 1) }}°C</span>
                                    @endif
                                    @if($m->humidite_air)
                                    <span>💧 {{ number_format($m->humidite_air, 0) }}%</span>
                                    @endif
                                </div>
                                @endif
                                <span class="text-xs px-2 py-0.5 rounded-full
                                            @if($station->statut === 'actif') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                            @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                    {{ ucfirst($station->statut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Animaux de la zone -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Animaux ({{ $zone->animaux->count() }})</h2>
                    <a href="{{ route('animaux.index') }}?zone_id={{ $zone->id }}" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                        Voir tous <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                @if($zone->animaux->isEmpty())
                <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                    Aucun animal suivi dans cette zone
                </div>
                @else
                <div class="p-4 grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($zone->animaux as $animal)
                    <a href="{{ route('animaux.show', $animal) }}" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <span class="text-2xl">
                            <!-- Icône d'espèce supprimée -->
                        </span>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $animal->nom ?? $animal->espece }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $animal->espece }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Alertes récentes -->
            @if($zone->alertes->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🚨 Alertes récentes</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($zone->alertes as $alerte)
                    <a href="{{ route('alertes.show', $alerte) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full
                                        @if($alerte->niveau === 'critique') bg-red-500
                                        @elseif($alerte->niveau === 'alerte') bg-orange-500
                                        @else bg-yellow-500 @endif"></span>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-white">{{ $alerte->titre }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $alerte->date_detection->diffForHumans() }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full
                                        @if($alerte->statut === 'resolue') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                {{ ucfirst($alerte->statut) }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Colonne latérale -->
        <div class="space-y-6">
            <!-- Informations -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📋 Informations</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Superficie</span>
                        <p class="font-medium text-gray-900 dark:text-white text-lg">{{ number_format($zone->superficie_km2) }} km²</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Type d'écosystème</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">
                            @if($zone->type_ecosysteme === 'foret_dense') 🌳 Forêt dense
                            @elseif($zone->type_ecosysteme === 'savane') 🌾 Savane
                            @elseif($zone->type_ecosysteme === 'zone_humide') 💧 Zone humide
                            @else {{ str_replace('_', ' ', $zone->type_ecosysteme) }} @endif
                        </p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Centre</span>
                        <p class="font-mono text-sm text-gray-900 dark:text-white">
                            {{ number_format($zone->centre_latitude, 4) }}, {{ number_format($zone->centre_longitude, 4) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($zone->description)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📝 Description</h2>
                </div>
                <div class="p-4">
                    <p class="text-gray-700 dark:text-gray-300">{{ $zone->description }}</p>
                </div>
            </div>
            @endif

            <!-- Résumé rapide -->
            <div class="bg-gradient-to-br from-eco-500 to-eco-600 rounded-xl p-6 text-white">
                <h3 class="font-semibold text-lg mb-4">Résumé</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="opacity-90">Stations actives</span>
                        <span class="font-bold">{{ $zone->stations->where('statut', 'actif')->count() }}/{{ $zone->stations->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="opacity-90">Animaux suivis</span>
                        <span class="font-bold">{{ $zone->animaux->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="opacity-90">Alertes actives</span>
                        <span class="font-bold">{{ $zone->alertes->whereNotIn('statut', ['resolue', 'ignoree'])->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($zone - > centre_latitude && $zone - > centre_longitude)
        const map = L.map('map-zone').setView([{
            {
                $zone - > centre_latitude
            }
        }, {
            {
                $zone - > centre_longitude
            }
        }], 12);

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri'
        }).addTo(map);

        // Marqueur du centre
        L.marker([{
                {
                    $zone - > centre_latitude
                }
            }, {
                {
                    $zone - > centre_longitude
                }
            }])
            .addTo(map)
            .bindPopup('<strong>{{ $zone->nom }}</strong><br>{{ $zone->parc_naturel }}');
        @else
        // Coordonnées manquantes, afficher une vue par défaut
        const map = L.map('map-zone').setView([7.5, -5.5], 6);

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri'
        }).addTo(map);
        @endif

        // Stations
        const _zone_bounds = [];
        @foreach($zone - > stations as $station)
        const _coords_ {
            {
                $station - > id
            }
        } = [{
            {
                $station - > latitude
            }
        }, {
            {
                $station - > longitude
            }
        }];
        L.circleMarker(_coords_ {
            {
                $station - > id
            }
        }, {
            radius: 8,
            fillColor: '{{ $station->statut === "actif" ? "#22c55e" : "#eab308" }}',
            color: '#fff',
            weight: 2,
            fillOpacity: 0.8
        }).addTo(map).bindPopup('<strong>{{ $station->nom }}</strong><br>{{ $station->code_station }}');
        _zone_bounds.push(_coords_ {
            {
                $station - > id
            }
        });
        @endforeach

        // Ajuster la vue pour inclure les stations/centre si présents
        if (_zone_bounds.length > 0) {
            map.fitBounds(_zone_bounds, {
                padding: [30, 30]
            });
        } else if ({
                {
                    $zone - > centre_latitude ? 'true' : 'false'
                }
            } && {
                {
                    $zone - > centre_longitude ? 'true' : 'false'
                }
            }) {
            map.setView([{
                {
                    $zone - > centre_latitude
                }
            }, {
                {
                    $zone - > centre_longitude
                }
            }], 12);
        }
    });
</script>
@endpush
@endsection