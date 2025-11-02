@extends('layouts.public')

{{-- OPTIMIZARE SEO: Titlul și Descrierea sunt generate din datele proprietății --}}
@section('title', $property->titlu . ' | ' . ucfirst($property->locatie) . ' | Imosync')
@section('description', \Illuminate\Support\Str::limit($property->descriere, 150))

@section('content')

    <div class="py-16 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-7xl">

            <div class="text-sm breadcrumbs mb-6 text-gray-500 dark:text-gray-400">
                <ul>
                    <li><a href="/">Accueil</a></li> 
                    <li><a href="/nos-biens">Nos Biens</a></li> 
                    <li>{{ $property->titlu }}</li>
                </ul>
            </div>

            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold font-serif text-gray-900 dark:text-white mb-2">
                        {{ $property->titlu }}
                    </h1>
                    <p class="text-xl text-gray-600 dark:text-gray-300">
                        {{ ucfirst($property->locatie) }} • {{ ucfirst($property->tip_proprietate) }}
                    </p>
                </div>
                
                <div class="text-right">
                    <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                        {{ number_format($property->pret, 0, ',', '.') }} €
                    </p>
                    <span class="text-sm text-gray-500">{{ $property->tip_tranzactie == 'vente' ? 'À vendre' : 'À louer' }}</span>
                </div>
            </div>

            <div class="relative mb-12">
                <img src="{{ $property->poza_principala ?: 'https://source.unsplash.com/1200x800/?luxury,home,realestate' }}" 
                     alt="{{ $property->titlu }}" 
                     class="w-full h-[60vh] object-cover rounded-lg shadow-xl">
                </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                
                <div class="lg:col-span-2">
                    <h2 class="text-3xl font-bold font-serif mb-4 text-gray-900 dark:text-white">Description</h2>
                    <div class="prose dark:prose-invert text-gray-700 dark:text-gray-300">
                        <p>{{ $property->descriere }}</p>
                    </div>

                    <div class="mt-8 p-6 bg-blue-50 dark:bg-gray-700 rounded-lg shadow">
                        <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Intéressé par ce bien ?</h3>
                        <a href="/contact" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Contacter l'agence (CRO)
                        </a>
                    </div>
                </div>

                <div>
                    <h2 class="text-3xl font-bold font-serif mb-4 text-gray-900 dark:text-white">Fiche Technique</h2>
                    
                    <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow mb-6">
                        <ul class="space-y-3">
                            <li class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
                                <strong>Surface habitable:</strong> <span>{{ $property->suprafata }} m²</span>
                            </li>
                            <li class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
                                <strong>Chambres:</strong> <span>{{ $property->camere }}</span>
                            </li>
                            <li class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
                                <strong>Salles de bain:</strong> <span>{{ $property->bai }}</span>
                            </li>
                            <li class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
                                <strong>Étage:</strong> <span>{{ $property->etaj ? ucfirst($property->etaj) : 'Non spécifié' }}</span>
                            </li>
                            <li class="flex justify-between">
                                <strong>Adresse:</strong> <span>{{ $property->adresa_exacta ?: 'Contactez l\'agence' }}</span>
                            </li>
                        </ul>
                    </div>

                    @if ($property->caracteristici)
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Commodités</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($property->caracteristici as $caracteristica)
                            <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-sm font-medium">
                                {{ ucfirst($caracteristica) }}
                            </span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection