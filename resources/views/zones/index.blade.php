@extends('layouts.app')

@section('title', 'Zones')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <!-- <h1 class="text-2xl font-bold text-gray-900 dark:text-white">🗺️ Zones Protégées</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestion des zones de conservation des parcs naturels</p> -->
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
                <span class="w-10 h-10 bg-eco-100 dark:bg-eco-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-draw-polygon text-eco-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Total zones</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-green-600">{{ number_format($stats['superficie_totale']) }}</span>
                <span class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-expand text-green-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">km² surveillés</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-blue-600">{{ $stats['parcs'] }}</span>
                <span class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-tree text-blue-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Parcs naturels</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-red-600">{{ $stats['alertes_actives'] }}</span>
                <span class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-bell text-red-600"></i>
                </span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Alertes actives</p>
        </div>
    </div>

    <!-- Filtres -->
    <div id="filtres" class="hidden bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                <input type="text" name="recherche" value="{{ request('recherche') }}"
                    placeholder="Nom, code, parc..."
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Parc naturel</label>
                <select name="parc" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    @foreach($parcs as $parc)
                    <option value="{{ $parc }}" {{ request('parc') === $parc ? 'selected' : '' }}>{{ $parc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Protection</label>
                <select name="protection" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Tous</option>
                    <option value="strict" {{ request('protection') === 'strict' ? 'selected' : '' }}>Stricte</option>
                    <option value="modere" {{ request('protection') === 'modere' ? 'selected' : '' }}>Modérée</option>
                    <option value="tampon" {{ request('protection') === 'tampon' ? 'selected' : '' }}>Tampon</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-search mr-1"></i> Filtrer
                </button>
                <a href="{{ route('zones.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Grille des zones -->
    @if($zones->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center border border-gray-200 dark:border-gray-700">
        <i class="fas fa-map text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Aucune zone</h3>
        <p class="text-gray-600 dark:text-gray-400">Aucune zone ne correspond à vos critères.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($zones as $zone)
        <div class="bg-white dark:bg-dark-card rounded-2xl border border-gray-200 dark:border-dark-border overflow-hidden hover:shadow-xl transition-all duration-300 group">
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2 mt-4 px-4">{{ $zone->nom }}</h3>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-900 text-xs font-bold rounded-full ml-4 mb-2">
                {{ ucfirst($zone->niveau_protection) }}
            </span>
            <div class="p-5">
                @if($zone->description)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $zone->description }}</p>
                @endif
                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-blue-600">{{ number_format($zone->superficie_km2) }}</div>
                        <div class="text-xs text-gray-500">km²</div>
                    </div>
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-amber-600">{{ $zone->animaux_count }}</div>
                        <div class="text-xs text-gray-500">Animaux</div>
                    </div>
                    <div class="text-center p-2 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <div class="text-lg font-bold text-purple-600">{{ $zone->stations_count }}</div>
                        <div class="text-xs text-gray-500">Stations</div>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
                    <span>📍 {{ $zone->parc_naturel }}</span>
                    <span>🆔 {{ $zone->code }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('zones.show', $zone) }}"
                        class="w-1/2 text-center py-2 text-green-700 font-semibold rounded-xl transition-colors mr-2 border border-transparent hover:underline">
                        Voir
                    </a>
                    <form action="{{ route('zones.destroy', $zone) }}" method="POST" class="w-1/2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cette zone ?')"
                            class="w-full py-2 text-red-700 font-semibold rounded-xl transition-colors border border-transparent hover:underline">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $zones->links() }}
    </div>
    @endif
</div>
@endsection