@extends('layouts.app')

@section('title', 'Modifier ' . $seuil->nom)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- En-tête -->
    <div class="flex items-center gap-4">
        <a href="{{ route('seuils.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Modifier le seuil</h1>
            <p class="text-gray-500 dark:text-gray-400">{{ $seuil->nom }} <span class="font-mono text-sm">({{ $seuil->parametre }})</span></p>
        </div>
    </div>

    <form action="{{ route('seuils.update', $seuil) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Informations générales -->
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Informations générales</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nom du seuil</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom', $seuil->nom) }}"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                    @error('nom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <textarea name="description" id="description" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">{{ old('description', $seuil->description) }}</textarea>
                </div>
                <div>
                    <label for="actions_recommandees" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Actions recommandées</label>
                    <textarea name="actions_recommandees" id="actions_recommandees" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">{{ old('actions_recommandees', $seuil->actions_recommandees) }}</textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="actif" id="actif" value="1" {{ old('actif', $seuil->actif) ? 'checked' : '' }}
                        class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500">
                    <label for="actif" class="text-sm font-medium text-gray-700 dark:text-gray-300">Seuil actif</label>
                </div>
            </div>
        </div>

        <!-- Seuils -->
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Valeurs des seuils</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Définissez les valeurs min/max pour chaque niveau. Unité: <strong>{{ $seuil->unite ?: 'N/A' }}</strong></p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Info -->
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <h3 class="font-medium text-blue-800 dark:text-blue-400 mb-3 flex items-center">
                            <span class="w-3 h-3 bg-blue-500 rounded mr-2"></span>
                            Info
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-blue-700 dark:text-blue-400 mb-1">Minimum</label>
                                <input type="number" step="any" name="seuil_info_min" value="{{ old('seuil_info_min', $seuil->seuil_info_min) }}"
                                    class="w-full px-3 py-2 text-sm border border-blue-300 dark:border-blue-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs text-blue-700 dark:text-blue-400 mb-1">Maximum</label>
                                <input type="number" step="any" name="seuil_info_max" value="{{ old('seuil_info_max', $seuil->seuil_info_max) }}"
                                    class="w-full px-3 py-2 text-sm border border-blue-300 dark:border-blue-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Attention -->
                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                        <h3 class="font-medium text-yellow-800 dark:text-yellow-400 mb-3 flex items-center">
                            <span class="w-3 h-3 bg-yellow-500 rounded mr-2"></span>
                            Attention
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-yellow-700 dark:text-yellow-400 mb-1">Minimum</label>
                                <input type="number" step="any" name="seuil_attention_min" value="{{ old('seuil_attention_min', $seuil->seuil_attention_min) }}"
                                    class="w-full px-3 py-2 text-sm border border-yellow-300 dark:border-yellow-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs text-yellow-700 dark:text-yellow-400 mb-1">Maximum</label>
                                <input type="number" step="any" name="seuil_attention_max" value="{{ old('seuil_attention_max', $seuil->seuil_attention_max) }}"
                                    class="w-full px-3 py-2 text-sm border border-yellow-300 dark:border-yellow-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Alerte -->
                    <div class="p-4 bg-orange-50 dark:bg-orange-900/20 rounded-lg border border-orange-200 dark:border-orange-800">
                        <h3 class="font-medium text-orange-800 dark:text-orange-400 mb-3 flex items-center">
                            <span class="w-3 h-3 bg-orange-500 rounded mr-2"></span>
                            Alerte
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-orange-700 dark:text-orange-400 mb-1">Minimum</label>
                                <input type="number" step="any" name="seuil_alerte_min" value="{{ old('seuil_alerte_min', $seuil->seuil_alerte_min) }}"
                                    class="w-full px-3 py-2 text-sm border border-orange-300 dark:border-orange-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs text-orange-700 dark:text-orange-400 mb-1">Maximum</label>
                                <input type="number" step="any" name="seuil_alerte_max" value="{{ old('seuil_alerte_max', $seuil->seuil_alerte_max) }}"
                                    class="w-full px-3 py-2 text-sm border border-orange-300 dark:border-orange-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Critique -->
                    <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                        <h3 class="font-medium text-red-800 dark:text-red-400 mb-3 flex items-center">
                            <span class="w-3 h-3 bg-red-500 rounded mr-2"></span>
                            Critique
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-red-700 dark:text-red-400 mb-1">Minimum</label>
                                <input type="number" step="any" name="seuil_critique_min" value="{{ old('seuil_critique_min', $seuil->seuil_critique_min) }}"
                                    class="w-full px-3 py-2 text-sm border border-red-300 dark:border-red-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs text-red-700 dark:text-red-400 mb-1">Maximum</label>
                                <input type="number" step="any" name="seuil_critique_max" value="{{ old('seuil_critique_max', $seuil->seuil_critique_max) }}"
                                    class="w-full px-3 py-2 text-sm border border-red-300 dark:border-red-700 rounded bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('seuils.index') }}" class="px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition">
                Annuler
            </a>
            <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                <i class="fas fa-save mr-2"></i>Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection