@extends('layouts.public')

{{-- Setăm Titlul și Descrierea SEO pentru pagina de blog --}}
@section('title', 'Blog - Investiții Imobiliare în România')
@section('description', 'Ultimele noutăți și analize despre piața imobiliară de lux din România. Ghiduri pentru investitori francofoni.')

@section('content')

    <div class="py-24 bg-gray-100 dark:bg-gray-800 text-center">
        <h1 class="text-5xl font-bold font-serif text-gray-900 dark:text-white">Blog Imosync</h1>
        <p class="text-lg text-gray-700 dark:text-gray-300 mt-2">Ghiduri, analize și noutăți pentru investitori</p>
    </div>

    <div class="py-20 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-3xl font-bold font-serif text-center mb-12 text-gray-900 dark:text-white">Articole Recente</h2>
            
            <div class="mb-12 pb-12 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-3xl font-bold font-serif mb-3 text-gray-900 dark:text-white">
                    <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        Top 5 Cartiere de Lux în București pentru Investiții în 2026
                    </a>
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Publicat pe 1 Noiembrie 2025 • Analiză Piață</p>
                <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">
                    O analiză detaliată a cartierelor Primăverii, Dorobanți, și Herăstrău, incluzând prețuri medii pe metru pătrat și potențialul de randament locativ...
                </p>
                <a href="#" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded-lg transition duration-300">
                    Citește mai mult
                </a>
            </div>

            <div class="mb-12 pb-12 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-3xl font-bold font-serif mb-3 text-gray-900 dark:text-white">
                    <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        Ghid Fiscal: Cum să cumperi un imobil în România ca nerezident
                    </a>
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Publicat pe 28 Octombrie 2025 • Ghid Investitor</p>
                <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">
                    Înțelegeți procesul de achiziție, taxele (TVA, impozit pe proprietate) și cum să structurați legal investiția (SRL vs persoană fizică) pentru a optimiza fiscalitatea...
                </p>
                <a href="#" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded-lg transition duration-300">
                    Citește mai mult
                </a>
            </div>

        </div>
    </div>

@endsection