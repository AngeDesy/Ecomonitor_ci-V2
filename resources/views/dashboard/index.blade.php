@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Vue d\'ensemble de la surveillance environnementale')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Zones actives -->
        <div class="bg-white dark:bg-dark-card rounded-2xl p-6 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Zones surveillées</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['zones'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-eco-600 dark:text-eco-400 mt-2">Parcs naturels de Côte d'Ivoire</p>
        </div>

        <!-- Stations -->
        <div class="bg-white dark:bg-dark-card rounded-2xl p-6 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Stations IoT</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['stations'] }}</p>
                </div>
                <div class="w-12 h-12 bg-eco-100 dark:bg-eco-900/30 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-eco-600 dark:text-eco-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-2 mt-2">
                <span class="inline-flex items-center gap-1 text-sm text-eco-600 dark:text-eco-400">
                    <span class="w-2 h-2 bg-eco-500 rounded-full"></span>
                    {{ $stats['stations_actives'] }} connectées
                </span>
            </div>
        </div>

        <!-- Animaux suivis -->
        <div class="bg-white dark:bg-dark-card rounded-2xl p-6 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Animaux suivis</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['animaux_suivis'] }}</p>
                </div>
                <div class="w-12 h-12 bg-warning-50 dark:bg-warning-900/30 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Avec traceurs GPS actifs</p>
        </div>

        <!-- Alertes -->
        <div class="bg-white dark:bg-dark-card rounded-2xl p-6 border border-gray-200 dark:border-dark-border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Alertes actives</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['alertes_actives'] }}</p>
                </div>
                <div class="w-12 h-12 {{ $stats['alertes_critiques'] > 0 ? 'bg-danger-50 dark:bg-danger-900/30' : 'bg-gray-100 dark:bg-gray-800' }} rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 {{ $stats['alertes_critiques'] > 0 ? 'text-danger-600 dark:text-danger-400' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
            @if($stats['alertes_critiques'] > 0)
            <p class="text-sm text-danger-600 dark:text-danger-400 mt-2 font-medium">
                🔴 {{ $stats['alertes_critiques'] }} critique(s) !
            </p>
            @else
            <p class="text-sm text-eco-600 dark:text-eco-400 mt-2">Aucune alerte critique</p>
            @endif
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Carte miniature -->
        <div class="lg:col-span-2 bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">Carte en direct</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Stations et animaux localisés</p>
                </div>
                <a href="{{ route('carte') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline flex items-center gap-1">
                    Plein écran
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
            <div id="dashboard-map" class="h-80"></div>
        </div>

        <!-- Dernières alertes -->
        <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-border">
                <h3 class="font-semibold text-gray-900 dark:text-white">Dernières alertes</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-dark-border">
                @forelse($dernieresAlertes as $alerte)
                <a href="{{ route('alertes.show', $alerte) }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-dark-border/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            @if($alerte->niveau === 'critique')
                            <div class="relative w-9 h-9 flex items-center justify-center">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-danger-400 opacity-50"></span>
                                <span class="relative inline-flex rounded-full h-8 w-8 bg-danger-500 flex items-center justify-center text-white font-bold">!</span>
                            </div>
                            @elseif($alerte->niveau === 'alerte')
                            <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-semibold">A</div>
                            @elseif($alerte->niveau === 'attention')
                            <div class="w-9 h-9 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 font-semibold">⚠</div>
                            @else
                            <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-semibold">i</div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $alerte->titre }}</p>
                                <p class="text-xs text-gray-400">{{ $alerte->date_detection->diffForHumans() }}</p>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">
                                {{ isset($alerte->zone) && $alerte->zone ? $alerte->zone->nom : 'Zone inconnue' }}
                                •
                                @if(!empty(trim(strip_tags($alerte->description ?? ''))))
                                {{ Str::limit(strip_tags($alerte->description), 80) }}
                                @else
                                Pas de description
                                @endif
                            </p>
                        </div>
                    </div>
                </a>
                @empty
                <div class="px-6 py-8 text-center">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Aucune alerte active</p>
                </div>
                @endforelse
            </div>
            @if($dernieresAlertes->count() > 0)
            <div class="px-4 py-3 border-t border-gray-200 dark:border-dark-border flex items-center justify-between">
                <a href="{{ route('alertes.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">
                    Voir toutes les alertes →
                </a>
                <a href="{{ route('alertes.index') }}?filter=critique" class="text-sm text-danger-600 hover:underline">Voir critiques</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Second row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Qualité de l'air -->
        <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border p-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Qualité de l'air globale</h3>

            <div class="flex items-center gap-6">
                <div class="relative w-32 h-32">
                    <svg class="w-32 h-32 transform -rotate-90">
                        <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none" class="text-gray-200 dark:text-dark-border"></circle>
                        <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none"
                            class="text-{{ $qualiteAir['couleur'] }}-500"
                            stroke-dasharray="352"
                            stroke-dashoffset="{{ $qualiteAir['indice'] ? 352 - (352 * min($qualiteAir['indice'], 100) / 100) : 352 }}">
                        </circle>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $qualiteAir['indice'] ?? '-' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">PM2.5</p>
                        </div>
                    </div>
                </div>

                <div class="flex-1">
                    <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $qualiteAir['niveau'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Moyenne des stations sur la dernière heure
                    </p>

                    <div class="mt-4 space-y-2">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-green-500 rounded"></span>
                            <span class="text-gray-600 dark:text-gray-400">0-12: Bon</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-yellow-500 rounded"></span>
                            <span class="text-gray-600 dark:text-gray-400">13-35: Modéré</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-red-500 rounded"></span>
                            <span class="text-gray-600 dark:text-gray-400">35+: Mauvais</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mesures par zone (avec pagination, items réduits) -->
        <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border p-4">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Mesures par zone</h3>

            <div class="divide-y divide-gray-100 dark:divide-dark-border max-h-[300px] overflow-y-auto">
                @forelse($mesuresParZone as $zone)
                <div class="flex items-center justify-between py-1.5 px-2">
                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $zone['zone'] }}</span>
                    <div class="flex items-center gap-3 text-xs">
                        @if($zone['temperature'])
                        <span class="text-gray-600 dark:text-gray-400">🌡️ {{ $zone['temperature'] }}°C</span>
                        @endif
                        @if($zone['humidite'])
                        <span class="text-gray-600 dark:text-gray-400">💧 {{ $zone['humidite'] }}%</span>
                        @endif
                        @if($zone['pm25'])
                        <span class="text-gray-600 dark:text-gray-400">🌫️ {{ $zone['pm25'] }}</span>
                        @endif
                        @if(!$zone['temperature'] && !$zone['humidite'] && !$zone['pm25'])
                        <span class="text-gray-400 dark:text-gray-500 italic">Pas de données</span>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Aucune zone configurée</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                @if(isset($zonesPaginator))
                <div class="flex items-center justify-center">
                    {{ $zonesPaginator->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Stations avec problèmes -->
    @if($stationsProblemes->count() > 0)
    <div class="bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 rounded-2xl p-6">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-warning-600 dark:text-warning-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div class="flex-1">
                <h3 class="font-semibold text-warning-800 dark:text-warning-200">Stations nécessitant une attention</h3>
                <div class="mt-3 space-y-2">
                    @foreach($stationsProblemes as $station)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-warning-700 dark:text-warning-300">
                            {{ $station->nom }} ({{ $station->code_station }})
                        </span>
                        <span class="text-warning-600 dark:text-warning-400">
                            @if($station->statut !== 'actif')
                            {{ ucfirst($station->statut) }}
                            @elseif($station->niveau_batterie && $station->niveau_batterie < 20)
                                Batterie: {{ $station->niveau_batterie }}%
                                @else
                                Déconnectée depuis {{ $station->derniere_communication?->diffForHumans() }}
                                @endif
                                </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser la carte
        const map = L.map('dashboard-map').setView([7.54, -5.55], 7); // Centre Côte d'Ivoire

        // Ajouter les tuiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Charger les données
        fetch('/api/map-data')
            .then(response => response.json())
            .then(data => {
                // Ajouter les stations
                data.stations.forEach(station => {
                    const color = station.connecte ? '#22c55e' : '#ef4444';
                    const marker = L.circleMarker([station.latitude, station.longitude], {
                        radius: 8,
                        fillColor: color,
                        color: '#fff',
                        weight: 2,
                        fillOpacity: 0.8
                    }).addTo(map);

                    let popup = `<strong>${station.nom}</strong><br>`;
                    popup += `<span class="text-xs">${station.statut}</span>`;
                    if (station.mesure) {
                        popup += `<br>🌡️ ${station.mesure.temperature}°C`;
                        popup += ` 💧 ${station.mesure.humidite}%`;
                    }
                    marker.bindPopup(popup);
                });

                // Ajouter les animaux
                data.animaux.forEach(animal => {
                    const color = animal.zone_dangereuse ? '#ef4444' : (animal.hors_zone ? '#f59e0b' : '#3b82f6');
                    const marker = L.circleMarker([animal.latitude, animal.longitude], {
                        radius: 6,
                        fillColor: color,
                        color: '#fff',
                        weight: 2,
                        fillOpacity: 0.9
                    }).addTo(map);

                    marker.bindPopup(`<strong>${animal.espece}</strong><br>${animal.nom || animal.identifiant}`);
                });

                // Ajouter les alertes
                data.alertes.forEach(alerte => {
                    const icon = L.divIcon({
                        className: 'alerte-marker',
                        html: `<div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center animate-pulse">
                             <span class="text-white text-xs">!</span>
                           </div>`,
                        iconSize: [24, 24]
                    });

                    L.marker([alerte.latitude, alerte.longitude], {
                            icon
                        })
                        .addTo(map)
                        .bindPopup(`<strong>${alerte.titre}</strong><br>${alerte.date}`);
                });
            })
            .catch(err => console.log('Erreur chargement carte:', err));
    });
</script>
@endpush