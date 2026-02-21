@extends('layouts.app')

@section('title', 'Carte temps réel')
@section('page-title', 'Carte temps réel')
@section('page-subtitle', 'Surveillance en direct des stations et animaux')

@push('styles')
<style>
    #fullscreen-map {
        height: calc(100vh - 180px);
        min-height: 500px;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Filtres et contrôles -->
    <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <!-- Filtres -->
            <div class="flex flex-wrap items-center gap-3">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" id="show-stations" checked class="rounded text-primary-600 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-gray-300">Stations</span>
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" id="show-animaux" checked class="rounded text-primary-600 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-gray-300">Animaux</span>
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" id="show-alertes" checked class="rounded text-primary-600 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-gray-300">Alertes</span>
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" id="show-zones" checked class="rounded text-primary-600 focus:ring-primary-500">
                    <span class="text-gray-700 dark:text-gray-300">Zones</span>
                </label>

                <div class="h-6 w-px bg-gray-200 dark:bg-dark-border mx-2"></div>

                <select id="zone-filter" class="text-sm rounded-lg border-gray-300 dark:border-dark-border dark:bg-dark-card dark:text-white focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Toutes les zones</option>
                    @foreach($zones as $zone)
                    <option value="{{ $zone->id }}">{{ $zone->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Légende et refresh -->
            <div class="flex items-center gap-4">
                <div class="hidden md:flex items-center gap-4 text-xs text-gray-600 dark:text-gray-400">
                    <div class="legend-item">
                        <span class="legend-dot bg-eco-500"></span>
                        Station OK
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot bg-danger-500"></span>
                        Station HS
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot bg-primary-500"></span>
                        Animal
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot bg-warning-500"></span>
                        Hors zone
                    </div>
                </div>

                <button id="refresh-map" class="flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualiser
                </button>
            </div>
        </div>
    </div>

    <!-- Carte plein écran -->
    <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden">
        <div id="fullscreen-map"></div>
    </div>

    <!-- Stats temps réel -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-dark-card rounded-xl border border-gray-200 dark:border-dark-border p-4 text-center">
            <p class="text-2xl font-bold text-gray-900 dark:text-white" id="stat-stations">-</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Stations connectées</p>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl border border-gray-200 dark:border-dark-border p-4 text-center">
            <p class="text-2xl font-bold text-gray-900 dark:text-white" id="stat-animaux">-</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Animaux localisés</p>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl border border-gray-200 dark:border-dark-border p-4 text-center">
            <p class="text-2xl font-bold text-danger-600 dark:text-danger-400" id="stat-alertes">-</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Alertes actives</p>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl border border-gray-200 dark:border-dark-border p-4 text-center">
            <p class="text-sm font-medium text-gray-900 dark:text-white" id="stat-update">-</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Dernière mise à jour</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser la carte
        const map = L.map('fullscreen-map').setView([7.54, -5.55], 7);

        // Couches de tuiles
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        });

        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri'
        });

        osmLayer.addTo(map);

        // Contrôle des couches
        L.control.layers({
            'Plan': osmLayer,
            'Satellite': satelliteLayer
        }).addTo(map);

        // Groupes de marqueurs
        let stationsLayer = L.layerGroup().addTo(map);
        let animauxLayer = L.layerGroup().addTo(map);
        let alertesLayer = L.layerGroup().addTo(map);
        let zonesLayer = L.layerGroup().addTo(map);

        // Fonction pour charger les données
        function loadMapData() {
            fetch('/api/map-data')
                .then(response => response.json())
                .then(data => {
                    // Effacer les couches
                    stationsLayer.clearLayers();
                    animauxLayer.clearLayers();
                    alertesLayer.clearLayers();
                    zonesLayer.clearLayers();

                    const zoneFilter = document.getElementById('zone-filter').value;

                    // Ajouter les zones
                    if (document.getElementById('show-zones').checked) {
                        data.zones.forEach(zone => {
                            if (zoneFilter && zone.id != zoneFilter) return;

                            if (zone.polygone && zone.polygone.coordinates) {
                                const coords = zone.polygone.coordinates[0].map(c => [c[1], c[0]]);
                                const color = zone.niveau_protection === 'strict' ? '#dc2626' :
                                    zone.niveau_protection === 'modere' ? '#f59e0b' : '#22c55e';

                                L.polygon(coords, {
                                        color: color,
                                        fillColor: color,
                                        fillOpacity: 0.1,
                                        weight: 2
                                    }).addTo(zonesLayer)
                                    .bindPopup(`<strong>${zone.nom}</strong><br>${zone.parc}`);
                            } else if (zone.centre_lat && zone.centre_lng) {
                                L.circle([zone.centre_lat, zone.centre_lng], {
                                        radius: 10000,
                                        color: '#3b82f6',
                                        fillColor: '#3b82f6',
                                        fillOpacity: 0.1
                                    }).addTo(zonesLayer)
                                    .bindPopup(`<strong>${zone.nom}</strong><br>${zone.parc}`);
                            }
                        });
                    }

                    // Ajouter les stations
                    if (document.getElementById('show-stations').checked) {
                        data.stations.forEach(station => {
                            if (zoneFilter && station.zone_id != zoneFilter) return;

                            const color = station.connecte ? '#22c55e' : '#ef4444';

                            const marker = L.circleMarker([station.latitude, station.longitude], {
                                radius: 10,
                                fillColor: color,
                                color: '#fff',
                                weight: 3,
                                fillOpacity: 0.9
                            }).addTo(stationsLayer);

                            let popup = `
                            <div class="p-2">
                                <h4 class="font-bold text-gray-900">${station.nom}</h4>
                                <p class="text-xs text-gray-500">${station.code}</p>
                                <div class="mt-2 space-y-1 text-sm">
                                    <p>Zone: ${station.zone || 'N/A'}</p>
                                    <p>Statut: <span class="${station.connecte ? 'text-green-600' : 'text-red-600'}">${station.statut}</span></p>
                                    ${station.niveau_batterie ? `<p>Batterie: ${station.niveau_batterie}%</p>` : ''}
                                    ${station.derniere_communication ? `<p>MAJ: ${station.derniere_communication}</p>` : ''}
                        `;

                            if (station.mesure) {
                                popup += `
                                <div class="mt-2 pt-2 border-t border-gray-200">
                                    <p>🌡️ ${station.mesure.temperature}°C</p>
                                    <p>💧 ${station.mesure.humidite}%</p>
                                    ${station.mesure.pm25 ? `<p>🌫️ PM2.5: ${station.mesure.pm25}</p>` : ''}
                                </div>
                            `;
                            }
                            popup += '</div></div>';

                            marker.bindPopup(popup);
                        });
                    }

                    // Ajouter les animaux
                    if (document.getElementById('show-animaux').checked) {
                        data.animaux.forEach(animal => {
                            const color = animal.zone_dangereuse ? '#ef4444' :
                                animal.hors_zone ? '#f59e0b' : '#3b82f6';

                            const marker = L.circleMarker([animal.latitude, animal.longitude], {
                                radius: 7,
                                fillColor: color,
                                color: '#fff',
                                weight: 2,
                                fillOpacity: 0.9
                            }).addTo(animauxLayer);

                            const popup = `
                            <div class="p-2">
                                <h4 class="font-bold text-gray-900">${animal.nom || animal.identifiant}</h4>
                                <p class="text-sm text-gray-600">${animal.espece}</p>
                                <div class="mt-2 space-y-1 text-xs">
                                    <p>Conservation: ${animal.statut_conservation}</p>
                                    <p>Activité: ${animal.activite}</p>
                                    ${animal.vitesse_kmh ? `<p>Vitesse: ${animal.vitesse_kmh} km/h</p>` : ''}
                                    ${animal.batterie_traceur ? `<p>Batterie: ${animal.batterie_traceur}%</p>` : ''}
                                    <p class="text-gray-400">MAJ: ${animal.date_position}</p>
                                </div>
                                ${animal.hors_zone ? '<p class="mt-2 text-orange-600 font-medium">⚠️ Hors zone habituelle</p>' : ''}
                                ${animal.zone_dangereuse ? '<p class="mt-2 text-red-600 font-medium">🚨 Zone dangereuse</p>' : ''}
                            </div>
                        `;

                            marker.bindPopup(popup);
                        });
                    }

                    // Ajouter les alertes
                    if (document.getElementById('show-alertes').checked) {
                        data.alertes.forEach(alerte => {
                            const pulseClass = alerte.niveau === 'critique' ? 'animate-ping' : '';

                            const icon = L.divIcon({
                                className: 'custom-marker',
                                html: `
                                <div class="relative">
                                    <div class="absolute -inset-2 bg-red-500 rounded-full opacity-30 ${pulseClass}"></div>
                                    <div class="relative w-6 h-6 bg-red-500 rounded-full flex items-center justify-center border-2 border-white shadow-lg">
                                        <span class="text-white text-xs font-bold">!</span>
                                    </div>
                                </div>
                            `,
                                iconSize: [30, 30],
                                iconAnchor: [15, 15]
                            });

                            L.marker([alerte.latitude, alerte.longitude], {
                                    icon
                                })
                                .addTo(alertesLayer)
                                .bindPopup(`
                                <div class="p-2">
                                    <h4 class="font-bold text-red-600">${alerte.titre}</h4>
                                    <p class="text-xs text-gray-500">${alerte.code}</p>
                                    <p class="text-sm mt-2">Niveau: <span class="font-medium">${alerte.niveau}</span></p>
                                    <p class="text-xs text-gray-400">${alerte.date}</p>
                                    <a href="/alertes/${alerte.id}" class="inline-block mt-2 text-sm text-blue-600 hover:underline">Voir détails →</a>
                                </div>
                            `);
                        });
                    }

                    // Mettre à jour les stats
                    updateStats();
                })
                .catch(err => console.error('Erreur:', err));
        }

        // Mettre à jour les stats
        function updateStats() {
            fetch('/api/stats-temps-reel')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('stat-stations').textContent =
                        `${data.stations_connectees}/${data.stations_total}`;
                    document.getElementById('stat-animaux').textContent = data.animaux_localises;
                    document.getElementById('stat-alertes').textContent = data.alertes_actives;
                    document.getElementById('stat-update').textContent =
                        new Date().toLocaleTimeString('fr-FR', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                });
        }

        // Event listeners
        document.getElementById('refresh-map').addEventListener('click', loadMapData);
        document.getElementById('show-stations').addEventListener('change', loadMapData);
        document.getElementById('show-animaux').addEventListener('change', loadMapData);
        document.getElementById('show-alertes').addEventListener('change', loadMapData);
        document.getElementById('show-zones').addEventListener('change', loadMapData);
        document.getElementById('zone-filter').addEventListener('change', loadMapData);

        // Charger les données initiales
        loadMapData();

        // Auto-refresh toutes les 30 secondes
        setInterval(loadMapData, 30000);
    });
</script>
@endpush