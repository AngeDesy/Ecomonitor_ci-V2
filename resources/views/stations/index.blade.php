@extends('layouts.app')

@section('title', 'Centre de Contrôle - Stations')

@push('styles')
<style>
    /* Animations */
    @keyframes pulse-glow {

        0%,
        100% {
            box-shadow: 0 0 5px currentColor;
        }

        50% {
            box-shadow: 0 0 20px currentColor, 0 0 30px currentColor;
        }
    }

    @keyframes radar-sweep {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes signal-wave {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        100% {
            transform: scale(2);
            opacity: 0;
        }
    }

    .pulse-active {
        animation: pulse-glow 2s ease-in-out infinite;
    }

    .float-animation {
        animation: float 3s ease-in-out infinite;
    }

    /* Grid pattern */
    .grid-pattern {
        background-image:
            linear-gradient(rgba(34, 197, 94, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(34, 197, 94, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
    }

    /* Station card hover */
    .station-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .station-card:hover {
        transform: translateY(-4px) scale(1.02);
    }

    /* Signal rings */
    .signal-ring {
        position: absolute;
        border: 2px solid currentColor;
        border-radius: 50%;
        animation: signal-wave 2s ease-out infinite;
    }

    .signal-ring:nth-child(2) {
        animation-delay: 0.4s;
    }

    .signal-ring:nth-child(3) {
        animation-delay: 0.8s;
    }

    /* Scrollbar custom */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: rgba(34, 197, 94, 0.3);
        border-radius: 3px;
    }
</style>
@endpush

@section('content')
<div class="grid-pattern min-h-screen -m-6 p-6" x-data="controlRoom()">

    <!-- En-tête simplifié sans titre ni logo station animé -->
    <div class="mb-6">
        <div class="flex flex-row-reverse items-center justify-end gap-4">
            <!-- Actions rapides -->
            <div class="flex items-center gap-3">
                <button @click="viewMode = viewMode === 'grid' ? 'list' : 'grid'"
                    class="p-3 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-green-500 transition-all">
                    <i :class="viewMode === 'grid' ? 'fas fa-list' : 'fas fa-th'" class="text-gray-600 dark:text-gray-400"></i>
                </button>
                <button @click="showFilters = !showFilters"
                    :class="showFilters ? 'bg-green-500 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400'"
                    class="p-3 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-green-500 transition-all">
                    <i class="fas fa-sliders-h"></i>
                </button>
                <a href="{{ route('carte') }}"
                    class="px-5 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-semibold shadow-lg shadow-green-500/30 hover:shadow-green-500/50 transition-all flex items-center gap-2">
                    <i class="fas fa-satellite"></i>
                    Vue Satellite
                </a>
            </div>
        </div>
    </div>

    <!-- 📊 DASHBOARD METRICS -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <!-- Total Stations -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-200 dark:border-gray-700 relative overflow-hidden group hover:border-green-500 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-500/10 to-transparent rounded-bl-full"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-4xl font-black text-gray-900 dark:text-white">{{ $stats['total'] }}</span>
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-broadcast-tower text-green-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Stations</p>
                <div class="mt-2 h-1 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <!-- Actives -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-200 dark:border-gray-700 relative overflow-hidden group hover:border-emerald-500 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-emerald-500/10 to-transparent rounded-bl-full"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-4xl font-black text-emerald-600">{{ $stats['actives'] }}</span>
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center relative">
                        <i class="fas fa-signal text-emerald-600 text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full pulse-active"></span>
                    </div>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">En ligne</p>
                <div class="mt-2 h-1 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-emerald-500 to-green-500 rounded-full"
                        style="width: {{ $stats['total'] > 0 ? ($stats['actives'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Maintenance -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-200 dark:border-gray-700 relative overflow-hidden group hover:border-amber-500 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-transparent rounded-bl-full"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-4xl font-black text-amber-600">{{ $stats['maintenance'] }}</span>
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wrench text-amber-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Maintenance</p>
                <div class="mt-2 h-1 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-amber-500 to-yellow-500 rounded-full"
                        style="width: {{ $stats['total'] > 0 ? ($stats['maintenance'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Batterie faible -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-200 dark:border-gray-700 relative overflow-hidden group hover:border-red-500 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-red-500/10 to-transparent rounded-bl-full"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-4xl font-black text-red-600">{{ $stats['batterie_faible'] }}</span>
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-battery-quarter text-red-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Batterie faible</p>
                <div class="mt-2 h-1 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-red-500 to-rose-500 rounded-full"
                        style="width: {{ $stats['total'] > 0 ? ($stats['batterie_faible'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Santé globale -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white relative overflow-hidden col-span-2 lg:col-span-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-bl-full"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-4xl font-black">{{ $stats['total'] > 0 ? round(($stats['actives'] / $stats['total']) * 100) : 0 }}%</span>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-heart-pulse text-xl"></i>
                    </div>
                </div>
                <p class="text-sm text-white/80 font-medium">Santé du réseau</p>
                <div class="mt-2 h-1 bg-white/30 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full"
                        style="width: {{ $stats['total'] > 0 ? ($stats['actives'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔧 FILTERS PANEL -->
    <div x-show="showFilters" x-collapse class="mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Recherche</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="recherche" value="{{ request('recherche') }}"
                            placeholder="Nom, code..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Statut</label>
                    <select name="statut" class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="actif" {{ request('statut') === 'actif' ? 'selected' : '' }}>🟢 Actif</option>
                        <option value="maintenance" {{ request('statut') === 'maintenance' ? 'selected' : '' }}>🟡 Maintenance</option>
                        <option value="inactif" {{ request('statut') === 'inactif' ? 'selected' : '' }}>🔴 Inactif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Type</label>
                    <select name="type" class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Tous les types</option>
                        <option value="multifonction" {{ request('type') === 'multifonction' ? 'selected' : '' }}>📡 Multifonction</option>
                        <option value="meteorologique" {{ request('type') === 'meteorologique' ? 'selected' : '' }}>🌤️ Météo</option>
                        <option value="qualite_air" {{ request('type') === 'qualite_air' ? 'selected' : '' }}>🌫️ Qualité air</option>
                        <option value="hydrologique" {{ request('type') === 'hydrologique' ? 'selected' : '' }}>💧 Hydrologique</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Zone</label>
                    <select name="zone_id" class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Toutes les zones</option>
                        @foreach($zones as $zone)
                        <option value="{{ $zone->id }}" {{ request('zone_id') == $zone->id ? 'selected' : '' }}>{{ $zone->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-semibold hover:shadow-lg hover:shadow-green-500/30 transition-all">
                        <i class="fas fa-filter mr-2"></i>Filtrer
                    </button>
                    <a href="{{ route('stations.index') }}" class="px-4 py-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- 🗺️ MINI MAP + STATIONS GRID -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

        <!-- Mini carte radar -->
        <div class="xl:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden sticky top-6">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-radar text-green-500"></i>
                        Radar des Stations
                    </h3>
                    <a href="{{ route('carte') }}" class="text-xs text-green-600 hover:text-green-700 font-medium">
                        Agrandir <i class="fas fa-expand-alt ml-1"></i>
                    </a>
                </div>
                <div id="mini-map" class="h-64 relative">
                    <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white dark:from-gray-800 to-transparent z-[400] pointer-events-none"></div>
                </div>

                <!-- Légende -->
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <span class="w-3 h-3 bg-green-500 rounded-full"></span> Actives
                        </span>
                        <span class="font-bold text-gray-900 dark:text-white">{{ $stats['actives'] }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <span class="w-3 h-3 bg-amber-500 rounded-full"></span> Maintenance
                        </span>
                        <span class="font-bold text-gray-900 dark:text-white">{{ $stats['maintenance'] }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <span class="w-3 h-3 bg-red-500 rounded-full"></span> Hors ligne
                        </span>
                        <span class="font-bold text-gray-900 dark:text-white">{{ $stats['total'] - $stats['actives'] - $stats['maintenance'] }}</span>
                    </div>
                </div>

                <!-- Stations récentes -->
                <div class="border-t border-gray-200 dark:border-gray-700 p-4">
                    <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Dernières Activités</h4>
                    <div class="space-y-2 max-h-40 overflow-y-auto custom-scroll">
                        @foreach($stations->take(5) as $station)
                        <a href="{{ route('stations.show', $station) }}"
                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition group">
                            <span class="w-2 h-2 rounded-full {{ $station->statut === 'actif' ? 'bg-green-500' : ($station->statut === 'maintenance' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate group-hover:text-green-600">{{ $station->nom }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $station->derniere_transmission ? $station->derniere_transmission->diffForHumans() : 'Jamais' }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Grille des stations -->
        <div class="xl:col-span-3">
            @if($stations->isEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-12 text-center border border-gray-200 dark:border-gray-700">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-broadcast-tower text-4xl text-gray-300 dark:text-gray-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Aucune station trouvée</h3>
                <p class="text-gray-500 dark:text-gray-400">Modifiez vos filtres ou ajoutez de nouvelles stations.</p>
            </div>
            @else

            <!-- Vue Grille -->
            <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($stations as $station)
                <a href="{{ route('stations.show', $station) }}" class="station-card block h-full">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-green-500 hover:shadow-xl hover:shadow-green-500/10 h-full min-h-[260px] flex flex-col justify-between">

                        <!-- Header avec statut animé -->
                        <div class="p-4 relative flex-1 flex flex-col justify-between">
                            <div class="flex items-start justify-between relative">
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl relative
                                        @if($station->type_station === 'multifonction') bg-gradient-to-br from-purple-100 to-indigo-100 dark:from-purple-900/30 dark:to-indigo-900/30
                                        @elseif($station->type_station === 'meteorologique') bg-gradient-to-br from-blue-100 to-sky-100 dark:from-blue-900/30 dark:to-sky-900/30
                                        @elseif($station->type_station === 'qualite_air') bg-gradient-to-br from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30
                                        @elseif($station->type_station === 'hydrologique') bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/30 dark:to-teal-900/30
                                        @else bg-gradient-to-br from-gray-100 to-slate-100 dark:from-gray-700 dark:to-slate-700 @endif">
                                        @if($station->type_station === 'multifonction') 📡
                                        @elseif($station->type_station === 'meteorologique') 🌤️
                                        @elseif($station->type_station === 'qualite_air') 🌫️
                                        @elseif($station->type_station === 'hydrologique') 💧
                                        @else 📊 @endif

                                        @if($station->statut === 'actif')
                                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white dark:border-gray-800"></span>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 dark:text-white">{{ $station->nom }}</h3>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $station->code_station }}</p>
                                    </div>
                                </div>

                                <!-- Badge statut -->
                                <div class="flex flex-col items-end gap-1">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold
                                        @if($station->statut === 'actif') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                        @elseif($station->statut === 'maintenance') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                                        @else bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 @endif">
                                        @if($station->statut === 'actif') ● EN LIGNE
                                        @elseif($station->statut === 'maintenance') ◐ MAINTENANCE
                                        @else ○ HORS LIGNE @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Métriques temps réel -->
                        @php
                        $derniereMesure = $station->mesures->last();
                        $healthScore = $station->niveau_batterie ?? 100;
                        @endphp
                        <div class="px-4 pb-4 flex-1 flex flex-col justify-end">
                            @if($derniereMesure)
                            <div class="grid grid-cols-3 gap-2 mb-3">
                                @if($derniereMesure->temperature_air !== null)
                                <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-2 text-center">
                                    <p class="text-lg font-bold text-orange-600">{{ number_format($derniereMesure->temperature_air, 1) }}°</p>
                                    <p class="text-[10px] text-orange-600/70 uppercase">Temp</p>
                                </div>
                                @endif
                                @if($derniereMesure->humidite_air !== null)
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-2 text-center">
                                    <p class="text-lg font-bold text-blue-600">{{ number_format($derniereMesure->humidite_air, 0) }}%</p>
                                    <p class="text-[10px] text-blue-600/70 uppercase">Humid</p>
                                </div>
                                @endif
                                @if($derniereMesure->pm25 !== null)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-2 text-center">
                                    <p class="text-lg font-bold text-gray-600 dark:text-gray-300">{{ number_format($derniereMesure->pm25, 0) }}</p>
                                    <p class="text-[10px] text-gray-500 uppercase">PM2.5</p>
                                </div>
                                @endif
                            </div>
                            @endif

                            <!-- Barre de santé / batterie -->
                            <div class="space-y-2">
                                @if($station->zone)
                                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-map-marker-alt text-green-500"></i>
                                    <span class="truncate">{{ $station->zone->nom }}</span>
                                </div>
                                @endif

                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-500
                                            @if($healthScore > 60) bg-gradient-to-r from-green-400 to-emerald-500
                                            @elseif($healthScore > 30) bg-gradient-to-r from-amber-400 to-yellow-500
                                            @else bg-gradient-to-r from-red-400 to-rose-500 @endif"
                                            style="width: {{ $healthScore }}%">
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-500 dark:text-gray-400 w-10 text-right">
                                        <i class="fas fa-battery-{{ $healthScore > 60 ? 'full text-green-500' : ($healthScore > 30 ? 'half text-amber-500' : 'quarter text-red-500') }} mr-1"></i>
                                        {{ $healthScore }}%
                                    </span>
                                </div>

                                <div class="flex items-center justify-between text-xs text-gray-400 dark:text-gray-500 pt-1">
                                    <span><i class="far fa-clock mr-1"></i>{{ $station->derniere_transmission ? $station->derniere_transmission->diffForHumans() : 'Jamais' }}</span>
                                    <span class="text-green-500 font-medium">Voir détails →</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Vue Liste -->
            <div x-show="viewMode === 'list'" x-cloak class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Station</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Zone</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Batterie</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Dernière activité</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($stations as $station)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center
                                        @if($station->type_station === 'multifonction') bg-purple-100 dark:bg-purple-900/30
                                        @elseif($station->type_station === 'meteorologique') bg-blue-100 dark:bg-blue-900/30
                                        @elseif($station->type_station === 'qualite_air') bg-green-100 dark:bg-green-900/30
                                        @elseif($station->type_station === 'hydrologique') bg-cyan-100 dark:bg-cyan-900/30
                                        @else bg-gray-100 dark:bg-gray-700 @endif">
                                        @if($station->type_station === 'multifonction') 📡
                                        @elseif($station->type_station === 'meteorologique') 🌤️
                                        @elseif($station->type_station === 'qualite_air') 🌫️
                                        @elseif($station->type_station === 'hydrologique') 💧
                                        @else 📊 @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $station->nom }}</p>
                                        <p class="text-xs text-gray-500 font-mono">{{ $station->code_station }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 capitalize">{{ str_replace('_', ' ', $station->type_station) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $station->zone->nom ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold
                                    @if($station->statut === 'actif') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                    @elseif($station->statut === 'maintenance') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                                    @else bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full 
                                        @if($station->statut === 'actif') bg-green-500
                                        @elseif($station->statut === 'maintenance') bg-amber-500
                                        @else bg-red-500 @endif"></span>
                                    {{ ucfirst($station->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full
                                            @if(($station->niveau_batterie ?? 100) > 60) bg-green-500
                                            @elseif(($station->niveau_batterie ?? 100) > 30) bg-amber-500
                                            @else bg-red-500 @endif"
                                            style="width: {{ $station->niveau_batterie ?? 100 }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-gray-500">{{ $station->niveau_batterie ?? 100 }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $station->derniere_transmission ? $station->derniere_transmission->diffForHumans() : 'Jamais' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('stations.show', $station) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-green-600 hover:text-green-700 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition">
                                    Détails <i class="fas fa-chevron-right text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($stations->hasPages())
            <div class="mt-6">
                {{ $stations->links() }}
            </div>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function controlRoom() {
        return {
            viewMode: 'grid',
            showFilters: false,

            init() {
                this.initMiniMap();
            },

            initMiniMap() {
                const map = L.map('mini-map', {
                    zoomControl: false,
                    attributionControl: false
                }).setView([6.5, -5.5], 6);

                L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);

                @php
                $stationsData = $stations->map(function($s) {
                    return [
                        'lat' => $s->latitude,
                        'lng' => $s->longitude,
                        'nom' => $s->nom,
                        'statut' => $s->statut,
                        'url' => route('stations.show', $s)
                    ];
                });
                @endphp
                const stations = @json($stationsData);

                stations.forEach(station => {
                    if (station.lat && station.lng) {
                        const color = station.statut === 'actif' ? '#22c55e' :
                            (station.statut === 'maintenance' ? '#f59e0b' : '#ef4444');

                        L.circleMarker([station.lat, station.lng], {
                                radius: 6,
                                fillColor: color,
                                color: '#fff',
                                weight: 2,
                                opacity: 1,
                                fillOpacity: 0.9
                            }).addTo(map)
                            .bindPopup(`<a href="${station.url}" class="font-semibold text-green-600">${station.nom}</a>`);
                    }
                });
            }
        }
    }
</script>
@endpush