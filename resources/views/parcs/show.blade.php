@extends('layouts.app')

@section('title', $parcData['nom'])
@section('page-title', $parcData['nom'])
@section('page-subtitle', 'Détails et surveillance du parc')

@section('content')
<div class="space-y-6">
    <!-- Bouton retour -->
    <div>
        <a href="{{ route('parcs.index') }}" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Retour aux parcs
        </a>
    </div>

    <!-- Bannière du parc -->
    @php
    $couleur = $infosParc['couleur'] ?? 'green';
    @endphp
    <div class="bg-gradient-to-r from-{{ $couleur }}-600 to-{{ $couleur }}-800 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    @if($infosParc && $infosParc['unesco'])
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-yellow-500 text-yellow-900 text-sm font-bold rounded-full mb-3">
                        🏛️ Patrimoine UNESCO
                    </span>
                    @endif
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $parcData['nom'] }}</h1>
                    @if($infosParc)
                    <p class="text-{{ $couleur }}-100 text-lg">📍 {{ $infosParc['region'] }} • Créé en {{ $infosParc['creation'] }}</p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-{{ $couleur }}-100 dark:bg-{{ $couleur }}-900/30 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">📐</span>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($parcData['superficie_totale']) }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">km² surveillés</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">🦒</span>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $parcData['animaux']->count() }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Animaux suivis</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">📡</span>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $parcData['stations']->count() }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Stations IoT</div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">🗺️</span>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $parcData['zones']->count() }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Zones</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne principale -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Carte du parc -->
            <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">🗺️ Carte du Parc</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Stations et animaux en temps réel</p>
                </div>
                <div id="parc-map" class="h-[400px]"></div>
            </div>

            <!-- Description -->
            @if($infosParc)
            <div class="bg-white dark:bg-dark-card rounded-2xl p-6 border border-gray-200 dark:border-dark-border">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">📖 À propos du parc</h2>
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-6">{{ $infosParc['description'] }}</p>

                <!-- Espèces phares -->
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-3">ESPÈCES EMBLÉMATIQUES</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($infosParc['especes_phares'] as $espece)
                        <span class="px-3 py-1.5 bg-{{ $couleur }}-50 dark:bg-{{ $couleur }}-900/20 text-{{ $couleur }}-700 dark:text-{{ $couleur }}-400 rounded-full text-sm font-medium">
                            {{ $espece }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <!-- Menaces -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-3">⚠️ MENACES PRINCIPALES</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($infosParc['menaces'] as $menace)
                        <span class="px-3 py-1.5 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 rounded-full text-sm font-medium">
                            {{ $menace }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Liste des animaux -->
            <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Animaux du Parc</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $parcData['animaux']->count() }} animaux suivis avec traceur GPS</p>
                    </div>
                    <a href="{{ route('animaux.index') }}" class="text-sm text-primary-600 hover:underline">Voir tous →</a>
                </div>

                @if($parcData['animaux']->count() > 0)
                <div class="divide-y divide-gray-200 dark:divide-dark-border max-h-96 overflow-y-auto">
                    @foreach($parcData['animaux'] as $animal)
                    <a href="{{ route('animaux.show', $animal) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <div class="w-12 h-12 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-2xl">
                            {{ strtoupper(substr($animal->espece,0,1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $animal->nom }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $animal->espece }} • {{ $animal->sexe ?? 'Non défini' }}</div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full
                                @if($animal->statut === 'actif') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                @elseif($animal->statut === 'surveillance') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                                @else bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400
                                @endif">
                                {{ ucfirst($animal->statut) }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                    <p>Aucun animal suivi dans ce parc</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Colonne latérale -->
        <div class="space-y-6">
            <!-- Zones du parc -->
            <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">📍 Zones du Parc</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-dark-border">
                    @foreach($parcData['zones'] as $zone)
                    <a href="{{ route('zones.show', $zone) }}" class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium text-gray-900 dark:text-white">{{ $zone->nom }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($zone->superficie_km2) }} km²</div>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($zone->niveau_protection === 'strict') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                @elseif($zone->niveau_protection === 'modere') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                                @else bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                @endif">
                                {{ ucfirst($zone->niveau_protection) }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Stations IoT -->
            <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">📡 Stations IoT</h2>
                </div>
                @if($parcData['stations']->count() > 0)
                <div class="divide-y divide-gray-200 dark:divide-dark-border max-h-80 overflow-y-auto">
                    @foreach($parcData['stations'] as $station)
                    <a href="{{ route('stations.show', $station) }}" class="block px-6 py-3 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full 
                                @if($station->statut === 'actif') bg-green-500 
                                @elseif($station->statut === 'maintenance') bg-amber-500 
                                @else bg-red-500 
                                @endif">
                            </span>
                            <div class="flex-1">
                                <div class="font-medium text-gray-900 dark:text-white text-sm">{{ $station->nom }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $station->type }}</div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                    <div class="text-3xl mb-2">📡</div>
                    <p class="text-sm">Aucune station</p>
                </div>
                @endif
            </div>

            <!-- Actions rapides -->
            <div class="bg-gradient-to-br from-{{ $couleur }}-50 to-{{ $couleur }}-100 dark:from-{{ $couleur }}-900/30 dark:to-{{ $couleur }}-800/30 rounded-2xl p-6 border border-{{ $couleur }}-200 dark:border-{{ $couleur }}-800">
                <h3 class="font-bold text-{{ $couleur }}-900 dark:text-{{ $couleur }}-100 mb-4">⚡ Actions Rapides</h3>
                <div class="space-y-2">
                    <a href="{{ route('carte') }}" class="flex items-center gap-3 px-4 py-3 bg-white dark:bg-dark-card rounded-xl hover:shadow-md transition">
                        <span class="text-xl">🗺️</span>
                        <span class="text-gray-700 dark:text-gray-300 font-medium">Voir sur la carte</span>
                    </a>
                    <a href="{{ route('alertes.index') }}" class="flex items-center gap-3 px-4 py-3 bg-white dark:bg-dark-card rounded-xl hover:shadow-md transition">
                        <span class="text-xl">🚨</span>
                        <span class="text-gray-700 dark:text-gray-300 font-medium">Voir les alertes</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const centreLat = {
            {
                $parcData['centre_lat'] ?? 7.5
            }
        };
        const centreLng = {
            {
                $parcData['centre_lng'] ?? -5.5
            }
        };

        const map = L.map('parc-map').setView([centreLat, centreLng], 10);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }).addTo(map);

        // Zones
        const zones = @json($parcData['zones']);
        zones.forEach(zone => {
            if (zone.centre_latitude && zone.centre_longitude) {
                L.circle([zone.centre_latitude, zone.centre_longitude], {
                    color: zone.niveau_protection === 'strict' ? '#dc2626' : (zone.niveau_protection === 'modere' ? '#d97706' : '#2563eb'),
                    fillOpacity: 0.2,
                    radius: Math.sqrt(zone.superficie_km2) * 500
                }).addTo(map).bindPopup(`<b>${zone.nom}</b><br>${zone.superficie_km2} km²`);
            }
        });

        // Stations
        const stations = @json($parcData['stations']);
        stations.forEach(station => {
            if (station.latitude && station.longitude) {
                const color = station.statut === 'actif' ? '#22c55e' : (station.statut === 'maintenance' ? '#f59e0b' : '#ef4444');
                L.circleMarker([station.latitude, station.longitude], {
                    radius: 8,
                    fillColor: color,
                    color: '#fff',
                    weight: 2,
                    fillOpacity: 0.9
                }).addTo(map).bindPopup(`<b>📡 ${station.nom}</b><br>${station.type}`);
            }
        });

        // Animaux
        const animaux = @json($parcData['animaux']);
        animaux.forEach(animal => {
            if (animal.derniere_position && animal.derniere_position.latitude) {
                const pos = animal.derniere_position;
                const icon = L.divIcon({
                    className: 'animal-marker',
                    html: `<div style="background: ${couleur}; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [30, 30],
                    iconAnchor: [15, 15]
                });
                L.marker([pos.latitude, pos.longitude], {
                        icon: icon
                    })
                    .addTo(map)
                    .bindPopup(`<b>${animal.nom}</b><br>${animal.espece}`);
            }
        });

        // Ajuster la vue pour voir tous les éléments
        const bounds = [];
        zones.forEach(z => {
            if (z.centre_latitude && z.centre_longitude) bounds.push([z.centre_latitude, z.centre_longitude]);
        });
        if (bounds.length > 1) {
            map.fitBounds(bounds, {
                padding: [30, 30]
            });
        }
    });
</script>
@endpush
@endsection