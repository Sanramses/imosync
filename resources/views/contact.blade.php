@extends('layouts.public')

@section('title', 'Contactez-Nous')
@section('description', 'Contactez nos agents immobiliers de luxe. Nous sommes disponibles pour discuter de votre projet immobilier à Paris, sur la Côte d\'Azur et partout en France.')

@section('content')

    <div class="py-24 bg-gray-100 dark:bg-gray-800 text-center">
        <h1 class="text-5xl font-bold font-serif text-gray-900 dark:text-white">Contactez-Nous</h1>
        <p class="text-lg text-gray-700 dark:text-gray-300 mt-2">Nous sommes à votre écoute pour tout projet.</p>
    </div>

    <div class="py-20 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            
            <div>
                <h2 class="text-3xl font-bold font-serif mb-6 text-gray-900 dark:text-white">Envoyez-nous un message</h2>
                
                <form action="#" method="POST">
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nom complet</label>
                        <input type="text" id="name" name="name" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Votre message</label>
                        <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">
                            Envoyer
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-gray-700 dark:text-gray-300">
                <h2 class="text-3xl font-bold font-serif mb-6 text-gray-900 dark:text-white">Nos Coordonnées</h2>
                <p class="text-lg mb-4">
                    Contactez-nous directement ou visitez notre agence principale.
                </p>
                <div class="space-y-4">
                    <p class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>123 Avenue des Champs-Élysées, 75008 Paris, France</span>
                    </p>
                    <p class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>+33 1 23 45 67 89</span>
                    </p>
                    <p class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>contact@imosync.com</span>
                    </p>
                </div>
            </div>

        </div>
    </div>

@endsection