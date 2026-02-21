<!DOCTYPE html>
<html lang="fr" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Eco2') - Surveillance Environnementale</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-[#E8F5E9] dark:bg-dark-bg min-h-screen font-sans transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:flex-col w-64 bg-white dark:bg-dark-card border-r border-gray-200 dark:border-dark-border">
            <!-- Logo -->
            <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-200 dark:border-dark-border">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center">
                    <img src="{{ asset('images/logoE.png') }}" alt="EcoMonitor CI" class="w-10 h-10 object-contain">
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-900 dark:text-white">Ecomonitor</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Côte d'Ivoire</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('carte') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('carte') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    Carte temps réel
                </a>

                <a href="{{ route('alertes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('alertes.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    Alertes
                    @if(isset($alertesNonLues) && $alertesNonLues > 0)
                    <span class="ml-auto bg-danger-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $alertesNonLues }}</span>
                    @endif
                </a>

                <a href="{{ route('stations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('stations.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v2M12 20v2M4 4l2 2M18 18l2 2M2 12h2M20 12h2" />
                    </svg>
                    <span>Stations</span>
                </a>

                <!-- <a href="{{ route('animaux.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('animaux.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                    </svg>
                    Animaux
                </a> -->

                <a href="{{ route('zones.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('zones.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Zones
                </a>

                <a href="{{ route('parcs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('parcs.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L8 8h2v3H8l-4 6h5v5h6v-5h5l-4-6h-2V8h2L12 2zm0 2.5L14.5 8h-1.5v3h2l2.5 4h-3.5v5h-4v-5H6.5l2.5-4h2V8h-1.5L12 4.5z"></path>
                    </svg>
                    Parcs & Réserves
                </a>

                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-dark-border">
                    <p class="px-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Administration</p>
                </div>

                <a href="{{ route('agents.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('agents.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Agents
                </a>

                <a href="{{ route('seuils.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('seuils.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-border' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    Seuils d'alertes
                </a>
            </nav>

            <!-- User section -->
            <div class="px-4 py-4 border-t border-gray-200 dark:border-dark-border">
                <a href="{{ route('profile') }}" class="flex items-center gap-3 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg p-2 transition">
                    <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center">
                        <span class="text-primary-700 dark:text-primary-400 font-semibold">AD</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">Admin</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">Profil & Déconnexion</p>
                    </div>
                </a>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top header -->
            <header class="bg-white dark:bg-dark-card border-b border-gray-200 dark:border-dark-border px-6 py-5">
                <div class="flex items-center justify-between">
                    <!-- Mobile menu button -->
                    <button class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-border">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <!-- Page title -->
                    <div class="flex-1 lg:flex-none">
                        @hasSection('page-title')
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">@yield('page-title')</h2>
                        @else
                        @php
                        $routeName = request()->route() ? request()->route()->getName() : null;
                        $routeLabel = $routeName ? \Illuminate\Support\Str::title(str_replace(['.','-','_'], ' ', explode('.', $routeName)[0])) : 'Dashboard';
                        @endphp
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $routeLabel }}</h2>
                        @endif

                        @hasSection('page-subtitle')
                        <p class="text-sm text-gray-500 dark:text-gray-400">@yield('page-subtitle')</p>
                        @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Surveillance environnementale</p>
                        @endif
                    </div>

                    <!-- Right section -->
                    <div class="flex items-center gap-4">
                        <!-- Dark mode toggle -->
                        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                            class="p-2 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-border transition-colors">
                            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            </svg>
                            <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </button>

                        <!-- Notifications -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="relative p-2 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-border transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                @if(isset($alertesNonLues) && $alertesNonLues > 0)
                                <span class="absolute -top-1 -right-1 min-w-[20px] h-5 bg-danger-500 text-white text-xs font-bold rounded-full flex items-center justify-center px-1">
                                    {{ $alertesNonLues > 99 ? '99+' : $alertesNonLues }}
                                </span>
                                @endif
                            </button>

                            <!-- Dropdown notifications -->
                            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">

                                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                                    <h3 class="font-semibold text-gray-900 dark:text-white">🔔 Notifications</h3>
                                    @if(isset($alertesNonLues) && $alertesNonLues > 0)
                                    <span class="text-xs bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-400 px-2 py-1 rounded-full">
                                        {{ $alertesNonLues }} non lue(s)
                                    </span>
                                    @endif
                                </div>

                                <div class="max-h-80 overflow-y-auto">
                                    @if(isset($dernieresAlertes) && $dernieresAlertes->count() > 0)
                                    @foreach($dernieresAlertes as $alerte)
                                    <a href="{{ route('alertes.show', $alerte) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition border-b border-gray-100 dark:border-gray-700 last:border-0">
                                        <div class="flex items-start gap-3">
                                            <span class="flex-shrink-0 w-2 h-2 mt-2 rounded-full
                                                    @if($alerte->niveau === 'critique') bg-red-500 animate-pulse
                                                    @elseif($alerte->niveau === 'alerte') bg-orange-500
                                                    @elseif($alerte->niveau === 'attention') bg-yellow-500
                                                    @else bg-blue-500 @endif"></span>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $alerte->titre }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                                    @if($alerte->station)
                                                    📍 {{ $alerte->station->nom }}
                                                    @elseif($alerte->animal)
                                                    {{ $alerte->animal->nom }}
                                                    @endif
                                                </p>
                                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $alerte->date_detection->diffForHumans() }}</p>
                                            </div>
                                            <span class="flex-shrink-0 px-2 py-0.5 text-xs rounded-full
                                                    @if($alerte->niveau === 'critique') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                                    @elseif($alerte->niveau === 'alerte') bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400
                                                    @elseif($alerte->niveau === 'attention') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                                    @else bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @endif">
                                                {{ ucfirst($alerte->niveau) }}
                                            </span>
                                        </div>
                                    </a>
                                    @endforeach
                                    @else
                                    <div class="p-8 text-center">
                                        <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune nouvelle alerte</p>
                                    </div>
                                    @endif
                                </div>

                                <div class="p-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                                    <a href="{{ route('alertes.index') }}" class="block text-center text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                        Voir toutes les alertes →
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Date/Time -->
                        <div class="hidden md:block text-right">
                            <p class="text-sm font-medium text-gray-900 dark:text-white" x-text="new Date().toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' })"></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400" x-data x-text="new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })" x-init="setInterval(() => $el.textContent = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }), 1000)"></p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main content area -->
            <main class="flex-1 overflow-y-auto p-6 bg-[#E8F5E9] dark:bg-dark-bg">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('scripts')
</body>

</html>