@extends('layouts.app')

@section('title', $agent->prenom . ' ' . $agent->nom)

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex items-center gap-4">
        <a href="{{ route('agents.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex items-center gap-4 flex-1">
            <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($agent->prenom, 0, 1) . substr($agent->nom, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $agent->prenom }} {{ $agent->nom }}
                    </h1>
                    @if($agent->statut === 'mission')
                    <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 rounded-full text-sm font-medium animate-pulse">
                        En mission
                    </span>
                    @endif
                </div>
                <p class="text-gray-500 dark:text-gray-400">
                    <span class="font-mono">{{ $agent->matricule }}</span>
                    <span class="mx-2">•</span>
                    <span class="capitalize">{{ str_replace('_', ' ', $agent->role) }}</span>
                    @if($agent->grade)
                    <span class="mx-2">•</span>
                    <span class="capitalize">{{ str_replace('_', ' ', $agent->grade) }}</span>
                    @endif
                </p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-medium
            @if($agent->statut === 'actif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
            @elseif($agent->statut === 'conge') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
            @elseif($agent->statut === 'mission') bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400
            @elseif($agent->statut === 'formation') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400
            @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
            {{ ucfirst($agent->statut) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne principale -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Coordonnées -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📞 Coordonnées</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($agent->user)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                            <a href="mailto:{{ $agent->user->email }}" class="font-medium text-gray-900 dark:text-white hover:text-primary-600">
                                {{ $agent->user->email }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($agent->telephone)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-phone text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Téléphone</p>
                            <a href="tel:{{ $agent->telephone }}" class="font-medium text-gray-900 dark:text-white hover:text-primary-600">
                                {{ $agent->telephone }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($agent->numero_radio)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-broadcast-tower text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Numéro radio</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $agent->numero_radio }}</p>
                        </div>
                    </div>
                    @endif
                    @if($agent->telephone_urgence)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-phone-volume text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tél. urgence</p>
                            <a href="tel:{{ $agent->telephone_urgence }}" class="font-medium text-gray-900 dark:text-white hover:text-primary-600">
                                {{ $agent->telephone_urgence }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Alertes assignées -->
            @if($agent->alertesAssignees && $agent->alertesAssignees->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🚨 Alertes assignées</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($agent->alertesAssignees as $alerte)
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
                                        @elseif($alerte->statut === 'en_cours') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                {{ ucfirst(str_replace('_', ' ', $alerte->statut)) }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-8 text-center">
                <i class="fas fa-clipboard-check text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Aucune alerte assignée actuellement</p>
            </div>
            @endif
        </div>

        <!-- Colonne latérale -->
        <div class="space-y-6">
            <!-- Informations professionnelles -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">💼 Profil professionnel</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Rôle</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $agent->role) }}</p>
                    </div>
                    @if($agent->grade)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Grade</span>
                        <p class="font-medium text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $agent->grade) }}</p>
                    </div>
                    @endif
                    @if($agent->zonePrincipalePrincipale)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Zone assignée</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $agent->zonePrincipale->nom }}</p>
                        @if($agent->zonePrincipale->parc_naturel)
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $agent->zonePrincipale->parc_naturel }}</p>
                        @endif
                    </div>
                    @endif
                    @if($agent->date_embauche)
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date d'embauche</span>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $agent->date_embauche->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $agent->date_embauche->diffForHumans() }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Compétences -->
            @if($agent->competences && count($agent->competences) > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">🎯 Compétences</h2>
                </div>
                <div class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($agent->competences as $competence)
                        <span class="px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full text-sm">
                            {{ $competence }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions rapides -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">⚡ Actions rapides</h2>
                </div>
                <div class="p-4 space-y-2">
                    @if($agent->telephone)
                    <a href="tel:{{ $agent->telephone }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <i class="fas fa-phone text-green-600"></i>
                        <span class="text-gray-700 dark:text-gray-300">Appeler</span>
                    </a>
                    @endif
                    @if($agent->user)
                    <a href="mailto:{{ $agent->user->email }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <i class="fas fa-envelope text-blue-600"></i>
                        <span class="text-gray-700 dark:text-gray-300">Envoyer un email</span>
                    </a>
                    @endif
                    @if($agent->zonePrincipale)
                    <a href="{{ route('zones.show', $agent->zonePrincipale) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <i class="fas fa-map text-primary-600"></i>
                        <span class="text-gray-700 dark:text-gray-300">Voir la zone</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Notes -->
            @if($agent->notes)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">📝 Notes</h2>
                </div>
                <div class="p-4">
                    <p class="text-gray-700 dark:text-gray-300">{{ $agent->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection