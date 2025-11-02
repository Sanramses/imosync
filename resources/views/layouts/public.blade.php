<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Immobilier de Luxe') - Imosync</title>
    <meta name="description" content="@yield('description', 'Découvrez les propriétés de luxe les plus exclusives de France avec Imosync. Agence immobilière de prestige.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 antialiased">
    <nav class="bg-white dark:bg-gray-900 shadow-sm" x-data="{ open: false }">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="text-2xl font-bold font-serif text-gray-900 dark:text-white">
                    Imosync
                </a>
                <div class="hidden md:flex space-x-6">
                    <a href="/" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Accueil</a>
                    <a href="/nos-biens" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Nos Biens</a>
                    <a href="/a-propos" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium">À Propos</a>
                    <a href="/contact" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Contact</a>
                    <a href="/blog" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Blog</a>
                    @auth
                        <a href="{{ route('properties.index') }}" class="text-purple-600 dark:text-purple-400 hover:text-blue-600 font-bold">
                            ADMIN
                        </a>
                    @endauth
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 dark:text-gray-200 underline">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
                <div class="md:hidden">
                    <button @click="open = !open" class="text-gray-800 dark:text-gray-200 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div :class="{'block': open, 'hidden': !open}" class="md:hidden mt-4">
                <a href="/" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Accueil</a>
                <a href="/nos-biens" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Nos Biens</a>
                <a href="/a-propos" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">À Propos</a>
                <a href="/contact" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Contact</a>
                <a href="/blog" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Blog</a>
                @auth
                    <a href="{{ route('properties.index') }}" class="block py-2 px-4 text-sm text-purple-600 dark:text-purple-400 font-bold hover:bg-gray-100 dark:hover:bg-gray-800 rounded">
                        ADMIN
                    </a>
                @endauth
                <hr class="my-2 border-gray-200 dark:border-gray-700">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block py-2 px-4 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer class="bg-gray-800 dark:bg-gray-900 text-gray-300 dark:text-gray-400 py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div>
                    <h3 class="text-2xl font-bold font-serif text-white mb-4">Imosync</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Votre agence immobilière de prestige, spécialisée dans les opportunités d'investissement à haut rendement en Roumanie et en Europe de l'Est.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Explorer</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="hover:text-white transition-colors">Accueil</a></li>
                        <li><a href="/nos-biens" class="hover:text-white transition-colors">Nos Biens (Vente)</a></li>
                        <li><a href="/nos-biens?tip_tranzactie=location" class="hover:text-white transition-colors">Nos Biens (Location)</a></li>
                        <li><a href="/a-propos" class="hover:text-white transition-colors">Notre Agence</a></li>
                        <li><a href="/blog" class="hover:text-white transition-colors">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Nos Services</h4>
                    <ul class="space-y-2">
                        <li><a href="/contact" class="hover:text-white transition-colors">Accompagnement Investisseur</a></li>
                        <li><a href="/contact" class="hover:text-white transition-colors">Estimer votre bien</a></li>
                        <li><a href="/contact" class="hover:text-white transition-colors">Conseil Juridique & Fiscal</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Contactez-nous</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-3 mt-1 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Iasi Roumanie</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+40 0745 910850</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>contact@imosync.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-700 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-400 mb-4 md:mb-0">
                    &copy; {{ date('Y') }} Imosync. Tous droits réservés. | Site créé par <a href="#" target="_blank" rel="noopener" class="font-medium text-gray-300 hover:text-white transition-colors">Sava Remus Marketing</a>
                </p>
                <div class="flex items-center space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="LinkedIn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.785-1.75-1.75s.784-1.75 1.75-1.75 1.75.785 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="Facebook">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                    <span class="border-l border-gray-600 h-6"></span>
                    <a href="#" class="text-sm hover:text-white transition-colors">Mentions Légales</a>
                    <a href="#" class="text-sm hover:text-white transition-colors">Confidentialité</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>