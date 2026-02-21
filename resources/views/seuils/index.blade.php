@extends('layouts.app')

@section('title', 'Seuils d\'alerte')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"> Configuration des Seuils</h1>
            <p class="text-gray-600 dark:text-gray-400">Paramétrage des seuils de déclenchement des alertes</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500 dark:text-gray-400">
                <span class="font-medium text-green-600">{{ $stats['actifs'] }}</span> actifs / {{ $stats['total'] }} total
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-600 mr-3"></i>
            <p class="text-green-800 dark:text-green-400">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <!-- Liste des seuils -->
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Paramètre</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Info</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Attention</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Alerte</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Critique</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($seuils as $seuil)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition {{ !$seuil->actif ? 'opacity-50' : '' }}">
                        <td class="px-4 py-4">
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $seuil->nom }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $seuil->parametre }}</p>
                                @if($seuil->unite)
                                <span class="text-xs text-gray-400 dark:text-gray-500">Unité: {{ $seuil->unite }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="text-sm">
                                @if($seuil->seuil_info_min || $seuil->seuil_info_max)
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded text-xs">
                                    @if($seuil->seuil_info_min){{ $seuil->seuil_info_min }}@endif
                                    @if($seuil->seuil_info_min && $seuil->seuil_info_max) - @endif
                                    @if($seuil->seuil_info_max){{ $seuil->seuil_info_max }}@endif
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="text-sm">
                                @if($seuil->seuil_attention_min || $seuil->seuil_attention_max)
                                <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 rounded text-xs">
                                    @if($seuil->seuil_attention_min){{ $seuil->seuil_attention_min }}@endif
                                    @if($seuil->seuil_attention_min && $seuil->seuil_attention_max) - @endif
                                    @if($seuil->seuil_attention_max){{ $seuil->seuil_attention_max }}@endif
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="text-sm">
                                @if($seuil->seuil_alerte_min || $seuil->seuil_alerte_max)
                                <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-400 rounded text-xs">
                                    @if($seuil->seuil_alerte_min){{ $seuil->seuil_alerte_min }}@endif
                                    @if($seuil->seuil_alerte_min && $seuil->seuil_alerte_max) - @endif
                                    @if($seuil->seuil_alerte_max){{ $seuil->seuil_alerte_max }}@endif
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="text-sm">
                                @if($seuil->seuil_critique_min || $seuil->seuil_critique_max)
                                <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 rounded text-xs font-medium">
                                    @if($seuil->seuil_critique_min){{ $seuil->seuil_critique_min }}@endif
                                    @if($seuil->seuil_critique_min && $seuil->seuil_critique_max) - @endif
                                    @if($seuil->seuil_critique_max){{ $seuil->seuil_critique_max }}@endif
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <form action="{{ route('seuils.toggle', $seuil) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $seuil->actif ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600' }}"
                                    title="{{ $seuil->actif ? 'Désactiver' : 'Activer' }}">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $seuil->actif ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <a href="{{ route('seuils.edit', $seuil) }}" class="text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($seuils->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $seuils->links() }}
        </div>
        @endif
    </div>

    <!-- Légende -->
    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="font-medium text-gray-900 dark:text-white mb-4"> Légende des niveaux</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-blue-500 rounded"></span>
                <span class="text-sm text-gray-600 dark:text-gray-400"><strong>Info:</strong> Notification informative</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-yellow-500 rounded"></span>
                <span class="text-sm text-gray-600 dark:text-gray-400"><strong>Attention:</strong> Surveillance accrue</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-orange-500 rounded"></span>
                <span class="text-sm text-gray-600 dark:text-gray-400"><strong>Alerte:</strong> Action requise</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-red-500 rounded"></span>
                <span class="text-sm text-gray-600 dark:text-gray-400"><strong>Critique:</strong> Intervention immédiate</span>
            </div>
        </div>
    </div>
</div>
@endsection