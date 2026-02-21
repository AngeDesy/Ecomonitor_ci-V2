@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="flex flex-col md:flex-row gap-8 mt-8">
    <!-- Carte profil à gauche -->
    <!-- <div class="w-full md:w-1/3 bg-white rounded-xl shadow p-0 flex flex-col items-center border border-gray-200">
        <div class="w-full h-24 rounded-t-xl bg-gradient-to-br from-green-400 to-green-700 relative flex items-center justify-center">
            <div class="absolute top-16 left-1/2 -translate-x-1/2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=4ade80&size=128" alt="Photo de profil" class="w-24 h-24 rounded-full border-4 border-white shadow">
                <span class="absolute bottom-2 right-2 bg-white rounded-full p-1 shadow text-green-700 cursor-pointer border border-gray-200">
                    <i class="fas fa-camera"></i>
                </span>
            </div>
        </div>
        <div class="mt-16 mb-2 text-center">
            <h2 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
            <p class="text-gray-500">Administrateur Système</p>
        </div>
        <div class="flex justify-between w-full px-8 mb-6">
            <div class="text-center">
                <div class="text-lg font-bold text-green-700">12</div>
                <div class="text-xs text-gray-400">Projets</div>
            </div>
            <div class="text-center">
                <div class="text-lg font-bold text-green-700">85%</div>
                <div class="text-xs text-gray-400">Performance</div>
            </div>
            <div class="text-center">
                <div class="text-lg font-bold text-green-700">3</div>
                <div class="text-xs text-gray-400">Ans</div>
            </div>
        </div>
        <a href="#" class="w-full py-2 mb-4 bg-gray-100 text-gray-700 font-semibold rounded-lg shadow hover:bg-green-50 transition">Voir le profil public</a>
    </div> -->

    <!-- Formulaire infos à droite -->
    <div class="w-full md:w-2/3 bg-white dark:bg-gray-900 rounded-xl shadow p-8">
        <div class="border-b mb-6">
            <nav class="flex gap-8" id="profile-tabs">
                <button type="button" class="py-2 border-b-2 border-green-600 text-green-700 font-semibold focus:outline-none tab-btn active" data-tab="tab-infos">Informations</button>
                <button type="button" class="py-2 text-gray-400 focus:outline-none tab-btn" data-tab="tab-securite">Sécurité</button>
                <button type="button" class="py-2 text-gray-400 focus:outline-none tab-btn" data-tab="tab-activite">Activité Récente</button>
            </nav>
        </div>
        <div id="tab-infos" class="tab-content block">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Prénom</label>
                    <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" value="{{ explode(' ', Auth::user()->name)[0] }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nom</label>
                    <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" value="{{ explode(' ', Auth::user()->name)[1] ?? '' }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Adresse Email</label>
                    <input type="email" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" value="{{ Auth::user()->email }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Localisation</label>
                    <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" value="Paris, France" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Téléphone</label>
                    <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" value="+33 6 12 34 56 78" readonly>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Bio</label>
                    <textarea class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" rows="2" readonly>Passionné par la protection de l'environnement et l'analyse de données écologiques.</textarea>
                </div>
            </div>
            <div class="flex justify-end mt-8">
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-green-700 hover:bg-green-800 text-white font-bold rounded-lg shadow transition flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Se déconnecter
                    </button>
                </form>
            </div>
        </div>
        <div id="tab-securite" class="tab-content hidden">
            <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Sécurité du compte</h3>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Mot de passe actuel</label>
                    <input type="password" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" placeholder="Mot de passe actuel">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nouveau mot de passe</label>
                    <input type="password" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" placeholder="Nouveau mot de passe">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Confirmer le mot de passe</label>
                    <input type="password" class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3" placeholder="Confirmer le mot de passe">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-green-700 hover:bg-green-800 text-white font-bold rounded-lg shadow transition">Mettre à jour</button>
                </div>
            </form>
        </div>
        <div id="tab-activite" class="tab-content hidden">
            <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Activité Récente</h3>
            <ul class="space-y-4">
                <li class="flex items-center gap-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 bg-green-100 text-green-700 rounded-full"><i class="fas fa-user-plus"></i></span>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">Nouvel utilisateur ajouté</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Vous avez invité "Marie Curie" à l'équipe Projet Alpha.</p>
                        <span class="text-xs text-gray-400">Il y a 2 heures</span>
                    </div>
                </li>
                <li class="flex items-center gap-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 bg-green-100 text-green-700 rounded-full"><i class="fas fa-file-alt"></i></span>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">Rapport mensuel généré</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Exportation des données de consommation énergétique de Mars.</p>
                        <span class="text-xs text-gray-400">Hier à 14:30</span>
                    </div>
                </li>
                <li class="flex items-center gap-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 bg-green-100 text-green-700 rounded-full"><i class="fas fa-edit"></i></span>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">Profil mis à jour</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Modification de votre numéro de téléphone.</p>
                        <span class="text-xs text-gray-400">Il y a 3 jours</span>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<script>
    // Onglets dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('border-b-2', 'border-green-600', 'text-green-700', 'font-semibold', 'active'));
                tabContents.forEach(c => c.classList.add('hidden'));
                this.classList.add('border-b-2', 'border-green-600', 'text-green-700', 'font-semibold', 'active');
                document.getElementById(this.dataset.tab).classList.remove('hidden');
                document.getElementById(this.dataset.tab).classList.add('block');
            });
        });
    });
</script>
@endsection