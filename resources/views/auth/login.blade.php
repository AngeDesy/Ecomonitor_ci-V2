<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - EcoMonitor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-white dark:bg-gray-900">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Colonne gauche : visuel/texte -->
        <div class="hidden md:flex w-1/2 bg-green-800 items-center justify-center relative">
            <div class="absolute inset-0 bg-green-800 opacity-90"></div>
            <div class="relative z-10 p-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">EcoMonitor</h1>
                <p class="text-lg text-white/90 max-w-md">Surveillez, analysez et protégez notre environnement grâce à nos outils de monitoring avancés. Rejoignez le mouvement pour un avenir durable.</p>
            </div>
        </div>
        <!-- Colonne droite : formulaire -->
        <div class="flex-1 flex items-center justify-center bg-white dark:bg-gray-900">
            <div class="w-full max-w-md p-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2 text-center">Bon retour !</h2>
                <p class="text-gray-500 dark:text-gray-400 text-center mb-8">Veuillez entrer vos identifiants pour accéder au tableau de bord environnemental.</p>
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="sr-only">Adresse Email</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-envelope"></i></span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                class="w-full pl-10 pr-4 py-4 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-600 focus:border-transparent transition text-base" placeholder="Adresse Email">
                        </div>
                        @error('email')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="sr-only">Mot de passe</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-lock"></i></span>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-4 py-4 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-600 focus:border-transparent transition text-base" placeholder="Mot de passe">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.classList.toggle('text-green-600');"><i class="fas fa-eye"></i></span>
                        </div>
                        @error('password')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-600 dark:text-gray-400">Se souvenir de moi</label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-green-700 dark:text-green-400 font-semibold hover:underline">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <button type="submit" class="w-full py-3 bg-green-700 hover:bg-green-800 text-white font-bold rounded-lg shadow transition text-lg">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>