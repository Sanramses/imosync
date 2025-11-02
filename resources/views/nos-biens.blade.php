@extends('layouts.public')

@section('title', 'Nos Biens Exclusifs en Roumanie | Filtre Avancé')
@section('description', 'Utilisez nos filtres avancés pour trouver des propriétés de luxe, villas et appartements à haut rendement à Bucarest, Cluj, et sur la Côte Roumaine.')

@section('content')

    <div class="py-16 bg-gray-100 dark:bg-gray-800 text-center">
        <h1 class="text-5xl font-bold font-serif text-gray-900 dark:text-white">Résultats de Recherche</h1>
        <p class="text-lg text-gray-700 dark:text-gray-300 mt-2">
            @if ($properties->count() > 0)
                {{ $properties->total() }} biens trouvés.
            @else
                Aucun bien trouvé pour cette sélection.
            @endif
        </p>
    </div>

    <div class="py-8 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">Filtres Actifs:</h2>
            <div class="flex flex-wrap gap-3">
                
                @foreach ($filters as $key => $value)
                    @if ($value && $key != 'page' && !is_array($value))
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full text-sm font-medium">
                            {{ ucfirst(str_replace(['_', '-'], ' ', $key)) }}: {{ ucfirst($value) }}
                        </span>
                    @endif
                @endforeach
                
                @if (count(array_filter($filters)) > 0)
                    <a href="/nos-biens" class="px-3 py-1 bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 rounded-full text-sm font-medium hover:bg-red-200">
                        Réinitialiser les filtres
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="container mx-auto px-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                @forelse ($properties as $property)
                    <div class="bg-white dark:bg-gray-700 shadow-xl rounded-lg overflow-hidden transition-transform duration-300 hover:scale-[1.02]">
                        <div class="relative">
                            <img src="{{ $property->poza_principala ?: 'https://source.unsplash.com/800x600/?luxury,realestate' }}" 
                                 alt="{{ $property->titlu }}" 
                                 class="w-full h-64 object-cover">
                            
                            <span class="absolute top-4 left-4 text-white text-xs font-bold px-3 py-1 rounded"
                                  :class="{ 'bg-purple-600': '{{ $property->tip_tranzactie }}' == 'location', 'bg-blue-600': '{{ $property->tip_tranzactie }}' == 'vente' }">
                                {{ ucfirst($property->tip_tranzactie) }}
                            </span>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">{{ $property->titlu }}</h3>
                            
                            <p class="text-blue-500 dark:text-blue-300 text-xl font-bold mb-4">
                                {{ number_format($property->pret, 0, ',', '.') }} €
                            </p>
                            
                            <p class="text-gray-700 dark:text-gray-300 mb-4 text-sm">
                                {{ $property->camere }} Chambres • {{ $property->bai }} Salles de bain • {{ $property->suprafata }} m²
                            </p>
                            
                            <p class="text-gray-500 dark:text-gray-400 text-xs">
                                {{ ucfirst($property->locatie) }} • {{ ucfirst($property->tip_proprietate) }}
                            </p>
                            
                            <a href="{{ route('properties.show', ['id' => $property->id]) }}" class="mt-4 inline-block text-blue-600 dark:text-blue-300 hover:underline font-medium">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="lg:col-span-3 text-center py-10">
                        <p class="text-2xl font-bold text-gray-600 dark:text-gray-400">Désolé, aucun bien ne correspond à vos critères.</p>
                        <p class="text-lg text-gray-500 mt-4">Essayez de réinitialiser les filtres ou de modifier votre recherche.</p>
                        <a href="/nos-biens" class="mt-6 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                            Réinitialiser la recherche
                        </a>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-12">
                {{ $properties->links() }}
            </div>

        </div>
    </div>

@endsection