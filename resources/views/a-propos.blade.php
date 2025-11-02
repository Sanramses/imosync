@extends('layouts.public')

@section('title', 'À Propos de Nous')
@section('description', 'Apprenez-en plus sur Imosync, votre agence partenaire pour l''immobilier de prestige en France.')

@section('content')

    <div class="py-24 bg-gray-100 dark:bg-gray-800 text-center">
        <h1 class="text-5xl font-bold font-serif text-gray-900 dark:text-white">Notre Agence</h1>
        <p class="text-lg text-gray-700 dark:text-gray-300 mt-2">L'excellence dans l'immobilier de luxe</p>
    </div>

    <div class="py-20 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="prose dark:prose-invert lg:prose-xl mx-auto">
                <p class="lead text-xl text-gray-700 dark:text-gray-300">
                    Fondée avec la passion de connecter les clients les plus exigeants avec les propriétés les plus extraordinaires de France, Imosync est plus qu'une simple agence immobilière.
                </p>
                <p>
                    Nous sommes une équipe de conseillers dévoués, experts dans l'art de vivre et connaisseurs du marché de luxe. Notre mission est de vous offrir un service sur mesure, discret et d'une efficacité inégalée.
                </p>
                <h3 class="font-serif font-bold">Nos Valeurs</h3>
                <ul>
                    <li><strong>Excellence:</strong> Nous visons la perfection dans chaque détail.</li>
                    <li><strong>Discrétion:</strong> Votre confidentialité est notre priorité absolue.</li>
                    <li><strong>Intégrité:</strong> Une transparence totale à chaque étape de votre projet.</li>
                </ul>
            </div>
        </div>
    </div>

@endsection