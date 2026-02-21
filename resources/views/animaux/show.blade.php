@extends('layouts.app')

@section('title', $animal->nom ?? $animal->espece)

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex items-center gap-4">
        <a href="{{ route('animaux.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex items-center gap-4 flex-1">
            <div class="w-16 h-16 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center text-4xl">
                @if(str_contains(strtolower($animal->espece), 'lion')) 🦁
                @elseif(str_contains(strtolower($animal->espece), 'éléphant')) 🐘
                @elseif(str_contains(strtolower($animal->espece), 'chimpanzé')) 🐵
                @elseif(str_contains(strtolower($animal->espece), 'hippo')) 🦛
                @elseif(str_contains(strtolower($animal->espece), 'buffle')) 🐃
                @else 🦌 @endif
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $animal->nom ?? $animal->espece }}
                    </h1>
                    <span class="px-2 py-1 rounded-full text-xs font-bold
                        @if($animal->statut_conservation === 'CR') bg-red-600 text-white
                        @elseif($animal->statut_conservation === 'EN') bg-orange-500 text-white
                        @elseif($animal->statut_conservation === 'VU') bg-yellow-500 text-white
                        @else bg-green-500 text-white @endif">
                        {{ $animal->statut_conservation }}
                    </span>
                    @if($animal->sexe)
                    <span class="text-2xl">{{ $animal->sexe === 'male' ? '♂️' : '♀️' }}</span>
                    @endif
                </div>
                <p class="text-gray-500 dark:text-gray-400">
                    {{ $animal->espece }} • <em>{{ $animal->nom_scientifique }}</em>
                    <span class="mx-2">•</span>
                    <span class="font-mono text-sm">{{ $animal->identifiant_unique }}</span>
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne principale -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Carte avec trajectoire -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📍 Trajectoire (48h)</h2>
                    @if($dernierePosition)
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        Dernière position: {{ $dernierePosition->date_position->diffForHumans() }}
                    </span>
                    @endif
                </div>
                <div id="map-animal" class="h-96"></div>
                @if($dernierePosition)
                <div class="p-4 bg-gray-50 dark:bg-gray-700/50 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Latitude</span>
                        <p class="font-mono text-gray-900 dark:text-white">{{ number_format($dernierePosition->latitude, 6) }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Longitude</span>
                        <p class="font-mono text-gray-900 dark:text-white">{{ number_format($dernierePosition->longitude, 6) }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Vitesse</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ number_format($dernierePosition->vitesse_kmh, 1) }} km/h</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Activité</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ $dernierePosition->activite ?? 'Inconnue' }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Statistiques de mouvement -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📊 Statistiques (24h)</h2>
                </div>
                <div class="p-6 grid grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-route text-2xl text-blue-600"></i>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($statsMovement['distance_24h'], 1) }} km</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Distance parcourue</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-tachometer-alt text-2xl text-green-600"></i>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($statsMovement['vitesse_moyenne'], 1) }} km/h</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Vitesse moyenne</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center mb-2">
                            <i class="fas fa-exclamation-triangle text-2xl text-orange-600"></i>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $statsMovement['hors_zone_count'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Sorties de zone</p>
                    </div>
                </div>
            </div>

            <!-- Alertes récentes -->
            @if($animal->alertes->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🚨 Alertes récentes</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($animal->alertes as $alerte)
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
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Colonne latérale -->
        <div class="space-y-6">
            <!-- Informations biologiques -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🔬 Informations</h2>
                </div>
                <div class="p-4 space-y-4">
                    @if($animal->age_estime_annees)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Âge estimé</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $animal->age_estime_annees }} ans</p>
                    </div>
                    @endif
                    @if($animal->poids_kg)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Poids</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ number_format($animal->poids_kg) }} kg</p>
                    </div>
                    @endif
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Catégorie</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ $animal->categorie }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">État de santé</span>
                        <p class="font-medium 
                            @if($animal->etat_sante === 'bon') text-green-600
                            @elseif($animal->etat_sante === 'moyen') text-yellow-600
                            @else text-red-600 @endif">
                            {{ ucfirst($animal->etat_sante) }}
                        </p>
                    </div>
                    @if($animal->zonePrincipale)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Zone principale</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $animal->zonePrincipale->nom }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $animal->zonePrincipale->parc_naturel }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Traceur GPS -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📡 Traceur</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Type</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $animal->type_traceur) }}</p>
                    </div>
                    @if($animal->numero_traceur)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Numéro</span>
                        <p class="font-mono text-gray-900 dark:text-white">{{ $animal->numero_traceur }}</p>
                    </div>
                    @endif
                    @if($animal->date_pose_traceur)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de pose</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $animal->date_pose_traceur->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($animal->batterie_traceur_pct !== null)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Batterie</span>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                <div class="h-3 rounded-full {{ $animal->batterie_traceur_pct > 50 ? 'bg-green-500' : ($animal->batterie_traceur_pct > 20 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                    style="width: {{ $animal->batterie_traceur_pct }}%"></div>
                            </div>
                            <span class="font-bold {{ $animal->batterie_traceur_pct > 50 ? 'text-green-600' : ($animal->batterie_traceur_pct > 20 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $animal->batterie_traceur_pct }}%
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Notes -->
            @if($animal->notes || $animal->notes_sante)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📝 Notes</h2>
                </div>
                <div class="p-4 space-y-3">
                    @if($animal->notes)
                    <p class="text-gray-700 dark:text-gray-300">{{ $animal->notes }}</p>
                    @endif
                    @if($animal->notes_sante)
                    <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                        <p class="text-sm font-medium text-yellow-800 dark:text-yellow-400">Notes santé:</p>
                        <p class="text-yellow-700 dark:text-yellow-300">{{ $animal->notes_sante }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const positions = @json($positions - > map(fn($p) => ['lat' => $p - > latitude, 'lng' => $p - > longitude, 'date' => $p - > date_position - > format('d/m H:i')]));

        if (positions.length === 0) return;

        const lastPos = positions[positions.length - 1];
        const map = L.map('map-animal').setView([lastPos.lat, lastPos.lng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Tracer la trajectoire
        const latlngs = positions.map(p => [p.lat, p.lng]);
        L.polyline(latlngs, {
            color: '#3b82f6',
            weight: 3,
            opacity: 0.7
        }).addTo(map);

        // Marqueur position actuelle
        L.marker([lastPos.lat, lastPos.lng])
            .addTo(map)
            .bindPopup('<strong>Position actuelle</strong><br>' + lastPos.date);

        // Point de départ
        if (positions.length > 1) {
            const firstPos = positions[0];
            L.circleMarker([firstPos.lat, firstPos.lng], {
                radius: 8,
                fillColor: '#10b981',
                color: '#fff',
                weight: 2,
                fillOpacity: 0.8
            }).addTo(map).bindPopup('Départ: ' + firstPos.date);
        }

        // Ajuster la vue
        if (latlngs.length > 1) {
            map.fitBounds(latlngs);
        }
    });
</script>
@endpush
@endsection