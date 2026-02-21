@extends('layouts.app')

@section('title', $station->nom . ' - Station')

@push('styles')
<style>
    /* Animations */
    @keyframes pulse-ring {
        0% { transform: scale(0.9); opacity: 1; }
        100% { transform: scale(1.3); opacity: 0; }
    }
    @keyframes gauge-fill {
        from { stroke-dashoffset: 283; }
    }
    @keyframes data-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }
    .pulse-ring {
        animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    .data-live {
        animation: data-pulse 2s ease-in-out infinite;
    }
    .float-animation {
        animation: float 3s ease-in-out infinite;
    }
    
    /* Gauge SVG */
    .gauge-bg {
        stroke: currentColor;
        opacity: 0.1;
    }
    .gauge-fill {
        stroke-linecap: round;
        transition: stroke-dashoffset 1.5s ease-out;
    }
    
    /* Grid pattern */
    .grid-pattern {
        background-image: 
            linear-gradient(rgba(34, 197, 94, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(34, 197, 94, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
    }
    
    /* Glassmorphism */
    .glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .dark .glass {
        background: rgba(31, 41, 55, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>
@endpush

@section('content')
<div class="grid-pattern min-h-screen -m-6 p-6" x-data="stationDashboard()">
    
    <!-- 🎯 HEADER -->
    <div class="mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <!-- Back + Info -->
            <div class="flex items-center gap-4">
                <a href="{{ route('stations.index') }}" 
                   class="p-3 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-green-500 transition-all group">
                    <i class="fas fa-arrow-left text-gray-500 group-hover:text-green-500"></i>
                </a>
                
                <div class="flex items-center gap-4">
                    <!-- Icon with status indicator -->
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shadow-lg
                            @if($station->type_station === 'multifonction') bg-gradient-to-br from-purple-500 to-indigo-600 shadow-purple-500/30
                            @elseif($station->type_station === 'meteorologique') bg-gradient-to-br from-blue-500 to-sky-600 shadow-blue-500/30
                            @elseif($station->type_station === 'qualite_air') bg-gradient-to-br from-green-500 to-emerald-600 shadow-green-500/30
                            @elseif($station->type_station === 'hydrologique') bg-gradient-to-br from-cyan-500 to-teal-600 shadow-cyan-500/30
                            @else bg-gradient-to-br from-gray-500 to-slate-600 shadow-gray-500/30 @endif">
                            @if($station->type_station === 'multifonction') 📡
                            @elseif($station->type_station === 'meteorologique') 🌤️
                            @elseif($station->type_station === 'qualite_air') 🌫️
                            @elseif($station->type_station === 'hydrologique') 💧
                            @else 📊 @endif
                        </div>
                        
                        <!-- Status pulse -->
                        @if($station->statut === 'actif')
                        <span class="absolute -bottom-1 -right-1 flex h-5 w-5">
                            <span class="pulse-ring absolute inline-flex h-full w-full rounded-full bg-green-400"></span>
                            <span class="relative inline-flex rounded-full h-5 w-5 bg-green-500 border-2 border-white dark:border-gray-900"></span>
                        </span>
                        @endif
                    </div>
                    
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-black text-gray-900 dark:text-white">{{ $station->nom }}</h1>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="font-mono text-sm text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded">{{ $station->code_station }}</span>
                            @if($station->zone)
                            <span class="text-gray-400">•</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                <i class="fas fa-map-marker-alt text-green-500 mr-1"></i>{{ $station->zone->nom }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Actions + Status -->
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2
                    @if($station->statut === 'actif') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                    @elseif($station->statut === 'maintenance') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                    @else bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 @endif">
                    @if($station->statut === 'actif')
                    <span class="w-2 h-2 bg-green-500 rounded-full data-live"></span> EN LIGNE
                    @elseif($station->statut === 'maintenance')
                    <span class="w-2 h-2 bg-amber-500 rounded-full"></span> MAINTENANCE
                    @else
                    <span class="w-2 h-2 bg-red-500 rounded-full"></span> HORS LIGNE
                    @endif
                </span>
                
                <a href="{{ route('carte') }}?station={{ $station->id }}" 
                   class="px-5 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-semibold shadow-lg shadow-green-500/30 hover:shadow-green-500/50 transition-all flex items-center gap-2">
                    <i class="fas fa-map"></i>
                    Voir sur carte
                </a>
            </div>
        </div>
    </div>

    <!-- 📊 LIVE METRICS DASHBOARD -->
    @php $derniereMesure = $mesures->last(); @endphp
    
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
        @if($derniereMesure)
        
        <!-- Temperature Gauge -->
        @if($derniereMesure->temperature_air !== null)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-orange-500 transition-all group">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-orange-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-orange-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * min($derniereMesure->temperature_air, 50) / 50) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">🌡️</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-orange-600 mt-2">{{ number_format($derniereMesure->temperature_air, 1) }}°C</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Température</p>
            </div>
        </div>
        @endif

        <!-- Humidity Gauge -->
        @if($derniereMesure->humidite_air !== null)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-blue-500 transition-all group">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-blue-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-blue-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * $derniereMesure->humidite_air / 100) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">💧</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-blue-600 mt-2">{{ number_format($derniereMesure->humidite_air, 0) }}%</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Humidité</p>
            </div>
        </div>
        @endif

        <!-- PM2.5 -->
        @if($derniereMesure->pm25 !== null)
        @php
            $pm25Level = $derniereMesure->pm25;
            $pm25Color = $pm25Level < 12 ? 'green' : ($pm25Level < 35 ? 'yellow' : ($pm25Level < 55 ? 'orange' : 'red'));
            $pm25Quality = $pm25Level < 12 ? 'Bon' : ($pm25Level < 35 ? 'Modéré' : ($pm25Level < 55 ? 'Mauvais' : 'Dangereux'));
        @endphp
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-{{ $pm25Color }}-500 transition-all">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-{{ $pm25Color }}-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-{{ $pm25Color }}-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * min($pm25Level, 100) / 100) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">🌫️</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-{{ $pm25Color }}-600 mt-2">{{ number_format($derniereMesure->pm25, 1) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">PM2.5 • {{ $pm25Quality }}</p>
            </div>
        </div>
        @endif

        <!-- Wind -->
        @if($derniereMesure->vitesse_vent !== null)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-teal-500 transition-all">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-teal-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-teal-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * min($derniereMesure->vitesse_vent, 100) / 100) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">💨</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-teal-600 mt-2">{{ number_format($derniereMesure->vitesse_vent, 1) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Vent km/h</p>
            </div>
        </div>
        @endif

        <!-- Pressure -->
        @if($derniereMesure->pression_atmospherique !== null)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-purple-500 transition-all">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-purple-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-purple-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * (($derniereMesure->pression_atmospherique - 950) / 100)) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">🔵</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-purple-600 mt-2">{{ number_format($derniereMesure->pression_atmospherique, 0) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Pression hPa</p>
            </div>
        </div>
        @endif

        <!-- Rain -->
        @if($derniereMesure->precipitation !== null)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-200 dark:border-gray-700 hover:border-sky-500 transition-all">
            <div class="flex flex-col items-center">
                <div class="relative w-24 h-24">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="gauge-bg text-sky-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"/>
                        <circle class="gauge-fill text-sky-500" cx="50" cy="50" r="45" fill="none" stroke-width="8"
                            stroke-dasharray="283" stroke-dashoffset="{{ 283 - (283 * min($derniereMesure->precipitation, 50) / 50) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl">🌧️</span>
                    </div>
                </div>
                <p class="text-2xl font-black text-sky-600 mt-2">{{ number_format($derniereMesure->precipitation, 1) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Pluie mm</p>
            </div>
        </div>
        @endif

        @else
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 text-center">
            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chart-line text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Aucune donnée</h3>
            <p class="text-gray-500">Cette station n'a pas encore transmis de mesures</p>
        </div>
        @endif
    </div>

    <!-- 📈 MAIN CONTENT -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Charts & Map -->
        <div class="xl:col-span-2 space-y-6">
            
            <!-- Evolution Chart -->
            @if($mesures->count() > 1)
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-area text-green-500"></i>
                        Évolution 24h
                    </h2>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 dark:text-gray-400 data-live flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            Temps réel
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <canvas id="chart-mesures" height="250"></canvas>
                </div>
            </div>
            @endif

            <!-- Map -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-green-500"></i>
                        Localisation
                    </h2>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <i class="fas fa-mountain"></i>
                        {{ $station->altitude_m ?? '?' }}m
                    </div>
                </div>
                <div id="map-station" class="h-72"></div>
                <div class="p-3 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400 font-mono">
                        {{ number_format($station->latitude, 6) }}, {{ number_format($station->longitude, 6) }}
                    </span>
                    <a href="https://www.google.com/maps?q={{ $station->latitude }},{{ $station->longitude }}" 
                       target="_blank"
                       class="text-green-600 hover:text-green-700 font-medium flex items-center gap-1">
                        Google Maps <i class="fas fa-external-link-alt text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if($station->alertes->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-bell text-red-500"></i>
                        Alertes récentes
                    </h2>
                    <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs font-bold rounded-lg">
                        {{ $station->alertes->count() }}
                    </span>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($station->alertes->take(5) as $alerte)
                    <a href="{{ route('alertes.show', $alerte) }}" class="flex items-center gap-4 p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition group">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                            @if($alerte->niveau === 'critique') bg-red-100 dark:bg-red-900/30 text-red-500
                            @elseif($alerte->niveau === 'alerte') bg-orange-100 dark:bg-orange-900/30 text-orange-500
                            @elseif($alerte->niveau === 'attention') bg-amber-100 dark:bg-amber-900/30 text-amber-500
                            @else bg-blue-100 dark:bg-blue-900/30 text-blue-500 @endif">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 dark:text-white truncate group-hover:text-green-600">{{ $alerte->titre }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $alerte->date_detection->diffForHumans() }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-lg text-xs font-bold
                            @if($alerte->statut === 'resolue') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                            @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 @endif">
                            {{ ucfirst($alerte->statut) }}
                        </span>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-500"></i>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Battery Card -->
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-bl-full"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-white/90">Batterie</h3>
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-battery-{{ ($station->niveau_batterie ?? 100) > 75 ? 'full' : (($station->niveau_batterie ?? 100) > 50 ? 'three-quarters' : (($station->niveau_batterie ?? 100) > 25 ? 'half' : 'quarter')) }} text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-5xl font-black mb-2">{{ $station->niveau_batterie ?? 100 }}%</p>
                    <div class="h-2 bg-white/30 rounded-full overflow-hidden">
                        <div class="h-full bg-white rounded-full transition-all duration-500" style="width: {{ $station->niveau_batterie ?? 100 }}%"></div>
                    </div>
                    <p class="text-sm text-white/70 mt-2">
                        @if(($station->niveau_batterie ?? 100) > 60)
                        <i class="fas fa-check-circle mr-1"></i> Niveau optimal
                        @elseif(($station->niveau_batterie ?? 100) > 30)
                        <i class="fas fa-exclamation-circle mr-1"></i> Recharge recommandée
                        @else
                        <i class="fas fa-exclamation-triangle mr-1"></i> Recharge urgente
                        @endif
                    </p>
                </div>
            </div>

            <!-- Tech Info -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-microchip text-green-500"></i>
                        Informations techniques
                    </h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Type</span>
                        <span class="font-semibold text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $station->type_station) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Énergie</span>
                        <span class="font-semibold text-gray-900 dark:text-white capitalize flex items-center gap-1">
                            @if($station->source_energie === 'solaire')
                            <i class="fas fa-sun text-amber-500"></i>
                            @elseif($station->source_energie === 'secteur')
                            <i class="fas fa-plug text-blue-500"></i>
                            @else
                            <i class="fas fa-battery-full text-green-500"></i>
                            @endif
                            {{ $station->source_energie }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Connectivité</span>
                        <span class="font-semibold text-gray-900 dark:text-white uppercase flex items-center gap-1">
                            @if($station->connectivite === 'wifi')
                            <i class="fas fa-wifi text-blue-500"></i>
                            @elseif($station->connectivite === 'satellite')
                            <i class="fas fa-satellite text-purple-500"></i>
                            @else
                            <i class="fas fa-signal text-green-500"></i>
                            @endif
                            {{ $station->connectivite }}
                        </span>
                    </div>
                    @if($station->date_installation)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Installation</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $station->date_installation->format('d/m/Y') }}</span>
                    </div>
                    @endif
                    @if($station->derniere_transmission)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Dernière transmission</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $station->derniere_transmission->diffForHumans() }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sensors -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-microchip text-green-500"></i>
                        Capteurs installés
                    </h3>
                </div>
                <div class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @forelse($station->capteurs_installes ?? [] as $capteur)
                        <span class="px-3 py-1.5 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 rounded-lg text-sm font-medium">
                            {{ $capteur }}
                        </span>
                        @empty
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Aucun capteur spécifié</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Last update -->
            @if($derniereMesure)
            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-2xl p-4 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Dernière mesure</span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ $derniereMesure->date_mesure->format('d/m/Y H:i:s') }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                    {{ $derniereMesure->date_mesure->diffForHumans() }}
                </p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function stationDashboard() {
    return {
        init() {
            this.initMap();
            this.initChart();
        },
        
        initMap() {
            const map = L.map('map-station').setView([{{ $station->latitude }}, {{ $station->longitude }}], 14);
            
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '© OpenStreetMap © CARTO'
            }).addTo(map);

            const icon = L.divIcon({
                html: `<div class="w-8 h-8 bg-green-500 rounded-full border-4 border-white shadow-lg flex items-center justify-center">
                    <span class="text-white text-xs">📡</span>
                </div>`,
                className: '',
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });

            L.marker([{{ $station->latitude }}, {{ $station->longitude }}], { icon })
                .addTo(map)
                .bindPopup(`<div class="text-center p-2">
                    <strong class="text-green-600">{{ $station->nom }}</strong><br>
                    <span class="text-gray-500 text-sm">{{ $station->code_station }}</span>
                </div>`);
        },
        
        initChart() {
            const ctx = document.getElementById('chart-mesures');
            if (!ctx) return;
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels'] ?? []),
                    datasets: [
                        {
                            label: 'Température (°C)',
                            data: @json($chartData['temperature'] ?? []),
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 0,
                            borderWidth: 2
                        },
                        {
                            label: 'Humidité (%)',
                            data: @json($chartData['humidite'] ?? []),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 0,
                            borderWidth: 2
                        },
                        {
                            label: 'PM2.5',
                            data: @json($chartData['pm25'] ?? []),
                            borderColor: '#6b7280',
                            backgroundColor: 'rgba(107, 114, 128, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 0,
                            borderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    }
                }
            });
        }
    }
}
</script>
@endpush
                </div>
            </div>

            <!-- Alertes récentes -->
            @if($station->alertes->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🚨 Alertes récentes</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($station->alertes as $alerte)
                    <a href="{{ route('alertes.show', $alerte) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full
                                        @if($alerte->niveau === 'critique') bg-red-500
                                        @elseif($alerte->niveau === 'alerte') bg-orange-500
                                        @elseif($alerte->niveau === 'attention') bg-yellow-500
                                        @else bg-blue-500 @endif"></span>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $alerte->titre }}</p>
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
            <!-- Informations techniques -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">⚙️ Informations</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Type</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $station->type_station) }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Source d'énergie</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ $station->source_energie }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Connectivité</span>
                        <p class="font-medium text-gray-900 dark:text-white uppercase">{{ $station->connectivite }}</p>
                    </div>
                    @if($station->date_installation)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date d'installation</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $station->date_installation->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($station->derniere_communication)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Dernière communication</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $station->derniere_communication->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-500">{{ $station->derniere_communication->diffForHumans() }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Batterie -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🔋 Batterie</h2>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-3xl font-bold {{ $station->niveau_batterie > 50 ? 'text-green-600' : ($station->niveau_batterie > 20 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $station->niveau_batterie }}%
                        </span>
                        <i class="fas fa-battery-{{ $station->niveau_batterie > 75 ? 'full text-green-500' : ($station->niveau_batterie > 50 ? 'three-quarters text-green-500' : ($station->niveau_batterie > 25 ? 'half text-yellow-500' : 'quarter text-red-500')) }} text-3xl"></i>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                        <div class="h-3 rounded-full {{ $station->niveau_batterie > 50 ? 'bg-green-500' : ($station->niveau_batterie > 20 ? 'bg-yellow-500' : 'bg-red-500') }}"
                            style="width: {{ $station->niveau_batterie }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Capteurs installés -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🔬 Capteurs</h2>
                </div>
                <div class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($station->capteurs_installes ?? [] as $capteur)
                        <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm">
                            {{ $capteur }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($station->description)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📝 Description</h2>
                </div>
                <div class="p-4">
                    <p class="text-gray-700 dark:text-gray-300">{{ $station->description }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Carte
        const map = L.map('map-station').setView([{
            {
                $station - > latitude
            }
        }, {
            {
                $station - > longitude
            }
        }], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        L.marker([{
                {
                    $station - > latitude
                }
            }, {
                {
                    $station - > longitude
                }
            }])
            .addTo(map)
            .bindPopup('<strong>{{ $station->nom }}</strong>');

        // Graphique
        @if($mesures - > count() > 1)
        const ctx = document.getElementById('chart-mesures').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                        label: 'Température (°C)',
                        data: @json($chartData['temperature']),
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Humidité (%)',
                        data: @json($chartData['humidite']),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'PM2.5',
                        data: @json($chartData['pm25']),
                        borderColor: '#6b7280',
                        backgroundColor: 'rgba(107, 114, 128, 0.1)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
        @endif
    });
</script>
@endpush
@endsection