@extends('layouts.app')

@section('title', 'Parcs & Réserves')
@section('page-title', 'Parcs & Réserves Naturelles')
@section('page-subtitle', 'Patrimoine naturel de Côte d\'Ivoire')

@section('content')
<div class="space-y-6">
    <!-- Bannière héroïque -->
    <!-- <div class="relative bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 rounded-2xl p-8 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="trees" patternUnits="userSpaceOnUse" width="20" height="20">
                        <path d="M10 20 L10 15 M10 15 L5 15 L10 5 L15 15 L10 15" stroke="currentColor" fill="none" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100" height="100" fill="url(#trees)"/>
            </svg>
        </div>
        <div class="relative z-10">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">🌿 Aires Protégées de Côte d'Ivoire</h1>
            <p class="text-green-100 text-lg max-w-2xl">
                Découvrez les parcs nationaux et réserves naturelles qui préservent la biodiversité exceptionnelle de la Côte d'Ivoire.
            </p>
        </div>
        <div class="absolute right-8 bottom-4 text-8xl opacity-20">🦁</div>
    </div> -->

    <!-- Statistiques globales -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border text-center">
            <div class="text-3xl font-bold text-green-600">{{ $stats['total_parcs'] }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Parcs & Réserves</div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border text-center">
            <div class="text-3xl font-bold text-emerald-600">{{ number_format($stats['superficie_totale']) }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">km² protégés</div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border text-center">
            <div class="text-3xl font-bold text-amber-600">{{ $stats['total_animaux'] }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Animaux suivis</div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border text-center">
            <div class="text-3xl font-bold text-blue-600">{{ $stats['total_especes'] }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Espèces</div>
        </div>
        <div class="bg-white dark:bg-dark-card rounded-xl p-5 border border-gray-200 dark:border-dark-border text-center">
            <div class="text-3xl font-bold text-purple-600">{{ $stats['total_stations'] }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Stations IoT</div>
        </div>
    </div>

    <!-- Bannière vidéo + carte côte à côte -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start mt-0">
        <!-- Bannière vidéo gauche -->
        <div class="lg:col-span-2">
            <div class="relative rounded-2xl overflow-hidden -mb-2">
                <video src="{{ asset('videos/accueil.mp4') }}" autoplay loop muted playsinline class="w-full h-28 md:h-36 lg:h-44 object-cover">
                    Votre navigateur ne supporte pas la balise vidéo.
                </video>
                <div class="absolute inset-0 bg-black/10"></div>
            </div>
        </div>

        <!-- Carte droite (remplit le rectangle) -->
        <div class="flex items-center">
            <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden w-full">
                <div class="p-6 h-full flex flex-col justify-center">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Statistiques</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Système opérationnel et couverture des parcs</p>
                    <div id="parcs-map" class="h-[480px] md:h-[560px] w-full rounded-lg overflow-hidden"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grille des Parcs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($parcsData as $parc)
        @php
        $info = $infosParcs[$parc['nom']] ?? null;
        $couleur = $info['couleur'] ?? 'green';
        @endphp
        <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden hover:shadow-xl transition-all duration-300 group">

            <!-- Titre du parc -->
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2 mt-4 px-4">{{ $parc['nom'] }}</h3>
            @if($info && $info['unesco'])
            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-yellow-100 text-yellow-900 text-xs font-bold rounded-full ml-4 mb-2">
                🏛️ UNESCO
            </span>
            @endif

            <!-- Contenu -->
            <div class="p-5">

                <!-- Nom du parc visible sous le header -->
                <!-- Le nom du parc n'est plus répété ici -->
                @if($info)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $info['description'] }}</p>
                @endif

                <!-- Stats du parc -->
                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-{{ $couleur }}-600">{{ number_format($parc['superficie_totale']) }}</div>
                        <div class="text-xs text-gray-500">km²</div>
                    </div>
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-amber-600">{{ $parc['total_animaux'] }}</div>
                        <div class="text-xs text-gray-500">Animaux</div>
                    </div>
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-blue-600">{{ $parc['total_stations'] }}</div>
                        <div class="text-xs text-gray-500">Stations</div>
                    </div>
                </div>

                <!-- Espèces présentes -->
                @if($parc['animaux_par_espece']->count() > 0)
                <div class="mb-4">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">ESPÈCES SUIVIES</div>
                    <div class="flex flex-wrap gap-1">
                        @foreach($parc['animaux_par_espece']->take(4) as $espece => $count)
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-{{ $couleur }}-50 dark:bg-{{ $couleur }}-900/20 text-{{ $couleur }}-700 dark:text-{{ $couleur }}-400 text-xs rounded-full">
                            {{ $espece }} <span class="font-bold">({{ $count }})</span>
                        </span>
                        @endforeach
                        @if($parc['animaux_par_espece']->count() > 4)
                        <span class="text-xs text-gray-500">+{{ $parc['animaux_par_espece']->count() - 4 }} autres</span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Infos supplémentaires -->
                @if($info)
                <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
                    <span>📍 {{ $info['region'] }}</span>
                    <span>📅 Créé en {{ $info['creation'] }}</span>
                </div>
                @endif

                <div class="flex gap-2">
                    <a href="{{ route('parcs.show', urlencode($parc['nom'])) }}"
                        class="w-1/2 text-center py-2 text-green-700 font-semibold rounded-xl transition-colors mr-2 border border-transparent hover:underline">
                        Voir
                    </a>
                    <form action="{{ route('parcs.destroy', urlencode($parc['nom'])) }}" method="POST" class="w-1/2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce parc ?')"
                            class="w-full py-2 text-red-700 font-semibold rounded-xl transition-colors border border-transparent hover:underline">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Section informative -->
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-2xl p-6 border border-amber-200 dark:border-amber-800">
        <div class="flex items-start gap-4">
            <div class="text-4xl">🌍</div>
            <div>
                <h3 class="text-lg font-bold text-amber-900 dark:text-amber-100 mb-2">Conservation en Côte d'Ivoire</h3>
                <p class="text-amber-800 dark:text-amber-200 text-sm leading-relaxed">
                    La Côte d'Ivoire dispose d'un réseau de <strong>8 parcs nationaux</strong> et de nombreuses réserves couvrant environ
                    <strong>6,5% du territoire national</strong>. Trois sites sont inscrits au patrimoine mondial de l'UNESCO :
                    le Parc National de Taï, le Parc National de la Comoé et la Réserve du Mont Nimba (partagée avec la Guinée).
                    Ces aires protégées abritent une biodiversité exceptionnelle, dont plusieurs espèces menacées.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser la carte centrée sur la Côte d'Ivoire
        const map = L.map('parcs-map').setView([7.5, -5.5], 6);

        // Fond de carte
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }).addTo(map);

        // Données des parcs
        const parcs = @json($parcsData);
        const infos = @json($infosParcs);

        // Couleurs par parc
        const couleurs = {
            'Parc National de Taï': '#16a34a',
            'Parc National de la Comoé': '#ca8a04',
            'Parc National du Banco': '#059669',
            'Parc National du Mont Sangbé': '#2563eb',
            'Parc National des Îles Ehotilé': '#0891b2',
            'Réserve de Faune d\'Abokouamékro': '#ea580c',
            'Réserve Naturelle Intégrale du Mont Nimba': '#9333ea'
        };

        // Icônes par parc (désactivées pour éviter les logos animaux)
        const icones = {
            'Parc National de Taï': '',
            'Parc National de la Comoé': '',
            'Parc National du Banco': '',
            'Parc National du Mont Sangbé': '',
            'Parc National des Îles Ehotilé': '',
            'Réserve de Faune d\'Abokouamékro': '',
            'Réserve Naturelle Intégrale du Mont Nimba': ''
        };

        parcs.forEach(parc => {
            if (parc.centre_lat && parc.centre_lng) {
                const couleur = couleurs[parc.nom] || '#22c55e';
                const icone = icones[parc.nom] || '🌳';
                const info = infos[parc.nom];

                // Créer un cercle pour représenter la zone
                L.circle([parc.centre_lat, parc.centre_lng], {
                    color: couleur,
                    fillColor: couleur,
                    fillOpacity: 0.3,
                    radius: Math.sqrt(parc.superficie_totale) * 1000,
                    weight: 2
                }).addTo(map);

                // Créer un marqueur personnalisé
                const customIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background: ${couleur}; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3);">${icone}</div>`,
                    iconSize: [40, 40],
                    iconAnchor: [20, 20]
                });

                const marker = L.marker([parc.centre_lat, parc.centre_lng], {
                    icon: customIcon
                }).addTo(map);

                // Popup avec informations
                const popupContent = `
                <div style="min-width: 250px;">
                    <h3 style="font-weight: bold; font-size: 16px; margin-bottom: 8px; color: ${couleur};">${icone} ${parc.nom}</h3>
                    ${info && info.unesco ? '<span style="background: #fbbf24; color: #78350f; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: bold;">🏛️ UNESCO</span><br><br>' : ''}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 10px 0;">
                        <div style="background: #f3f4f6; padding: 8px; border-radius: 8px; text-align: center;">
                            <div style="font-weight: bold; color: ${couleur};">${Number(parc.superficie_totale).toLocaleString()}</div>
                            <div style="font-size: 11px; color: #6b7280;">km²</div>
                        </div>
                        <div style="background: #f3f4f6; padding: 8px; border-radius: 8px; text-align: center;">
                            <div style="font-weight: bold; color: #d97706;">${parc.total_animaux}</div>
                            <div style="font-size: 11px; color: #6b7280;">Animaux</div>
                        </div>
                    </div>
                    ${info ? `<p style="font-size: 12px; color: #6b7280; margin: 8px 0;">📍 ${info.region} • Créé en ${info.creation}</p>` : ''}
                    <a href="/parcs/${encodeURIComponent(parc.nom)}" style="display: block; background: ${couleur}; color: white; text-align: center; padding: 8px; border-radius: 8px; text-decoration: none; font-weight: 500; margin-top: 10px;">
                        Voir le parc →
                    </a>
                </div>
            `;

                marker.bindPopup(popupContent);
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection