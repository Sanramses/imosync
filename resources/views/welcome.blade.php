@extends('layouts.public')

{{-- ===== OPTIMIZARE SEO (Titlu și Descriere SUPER Țintite) ===== --}}
@section('title', 'Investir en Roumanie - Immobilier de Luxe et Rendement')
@section('description', 'Agence immobilière leader pour investir dans le luxe en Roumanie. Découvrez des biens à haut rendement à Bucarest, Cluj, Constanța. Service complet pour investisseurs francophones.')

{{-- Aici începe conținutul paginii --}}
@section('content')

    <div class="h-[70vh] min-h-[500px] bg-gray-800 bg-cover bg-center flex items-center justify-center text-white relative" style="background-image: url('https://source.unsplash.com/1600x900/?bucharest,architecture')">
        <div class="bg-black bg-opacity-50 inset-0 absolute"></div> <div class="relative z-10 p-10 text-center"> <h1 class="text-5xl md:text-7xl font-bold font-serif mb-4">Investissement de Prestige</h1>
            <p class="text-xl md:text-2xl text-gray-200">Votre porte d'entrée vers l'immobilier de luxe en Roumanie.</p>
        </div>
    </div>

    <div class="relative z-20 -mt-24"> <div class="container mx-auto px-6 max-w-6xl">
            <div x-data="{ tab: 'vente', showAdvanced: false }" class="bg-white dark:bg-gray-800 shadow-2xl rounded-lg p-6 md:p-8">
                
                <div class="flex border-b border-gray-200 dark:border-gray-700 mb-6">
                    <button @click="tab = 'vente'" 
                            :class="{ 'border-blue-600 text-blue-600 dark:text-blue-400': tab === 'vente', 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white': tab !== 'vente' }"
                            class="py-3 px-6 font-medium text-lg border-b-2 focus:outline-none transition-colors duration-300">
                        Vente
                    </button>
                    <button @click="tab = 'location'" 
                            :class="{ 'border-blue-600 text-blue-600 dark:text-blue-400': tab === 'location', 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white': tab !== 'location' }"
                            class="py-3 px-6 font-medium text-lg border-b-2 focus:outline-none transition-colors duration-300">
                        Location
                    </button>
                </div>

                <form action="/nos-biens" method="GET">
                    <input type="hidden" name="tip_tranzactie" x-bind:value="tab">

                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        
                        <div>
                            <label for="locatie" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lieu</label>
                            <select id="locatie" name="locatie" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Tous les lieux</option>
                                <option value="bucuresti">Bucarest</option>
                                <option value="cluj">Cluj-Napoca</option>
                                <option value="constanta">Constanța</option>
                                <option value="brasov">Brașov</option>
                                <option value="timisoara">Timișoara</option>
                            </select>
                        </div>

                        <div>
                            <label for="tip_proprietate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type de bien</label>
                            <select id="tip_proprietate" name="tip_proprietate" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Tous les types</option>
                                <option value="apartament">Appartement</option>
                                <option value="casa-vila">Maison / Villa</option>
                                <option value="penthouse">Penthouse</option>
                                <option value="teren">Terrain (Investissement)</option>
                            </select>
                        </div>

                        <div>
                            <label for="pret_max" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Prix Max (€)</label>
                            <input type="number" id="pret_max" name="pret_max" placeholder="Ex: 500000" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="md:pt-7">
                             <button type="button" @click="showAdvanced = !showAdvanced" class="w-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium py-3 px-4 rounded-lg text-lg transition duration-300 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 4v10m0-4v4m0 0v2m0-2h10m-10 0H2m10 0v2m0-2v-2m0 0v-2m0 0H2m10 0h10M4 6h16M4 12h16M4 18h16"></path></svg>
                                Plus
                            </button>
                        </div>

                        <div class="md:pt-7">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-lg transition duration-300 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Rechercher
                            </button>
                        </div>
                    </div>

                    <div x-show="showAdvanced" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-200" class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label for="camere_min" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Chambres (Min)</label>
                                <select id="camere_min" name="camere_min" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Indifférent</option>
                                    <option value="1">1+</option>
                                    <option value="2">2+</option>
                                    <option value="3">3+</option>
                                    <option value="4">4+</option>
                                </select>
                            </div>
                            <div>
                                <label for="bai_min" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Salles de bain (Min)</label>
                                <select id="bai_min" name="bai_min" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Indifférent</option>
                                    <option value="1">1+</option>
                                    <option value="2">2+</option>
                                    <option value="3">3+</option>
                                </select>
                            </div>
                            <div>
                                <label for="surface_min" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Surface (Min) m²</label>
                                <input type="number" id="surface_min" name="surface_min" placeholder="Ex: 80" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="etaj" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Étage</label>
                                <select id="etaj" name="etaj" class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Indifférent</option>
                                    <option value="parter">Rez-de-chaussée</option>
                                    <option value="ultimul_etaj">Dernier étage</option>
                                    <option value="intermediar">Intermédiaire</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h4 class="text-md font-medium text-gray-900 dark:text-white mb-2">Caractéristiques</h4>
                            <div class="flex flex-wrap gap-x-6 gap-y-2">
                                <label class="flex items-center text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="caracteristici[]" value="piscine" class="rounded text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                    <span class="ml-2">Piscine</span>
                                </label>
                                <label class="flex items-center text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="caracteristici[]" value="neuf" class="rounded text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                    <span class="ml-2">Neuf</span>
                                </label>
                                <label class="flex items-center text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="caracteristici[]" value="parking" class="rounded text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                    <span class="ml-2">Parking / Garage</span>
                                </label>
                                <label class="flex items-center text-gray-700 dark:text-gray-300">
                                    <input type="checkbox" name="caracteristici[]" value="vue" class="rounded text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                    <span class="ml-2">Vue d'exception</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <div class="pt-20 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold font-serif text-center mb-12 text-gray-900 dark:text-white">Pourquoi investir en Roumanie ?</h2>
            <p class="text-lg text-center text-gray-700 dark:text-gray-300 max-w-3xl mx-auto mb-12">
                Membre de l'UE, la Roumanie offre une croissance économique stable, une fiscalité attractive et des rendements locatifs parmi les plus élevés d'Europe.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <div class="text-5xl font-bold font-serif text-blue-600 dark:text-blue-400 mb-2">6-8%</div>
                    <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Rendement Locatif</h3>
                    <p class="text-gray-700 dark:text-gray-300">Rendement locatif brut moyen dans les grandes villes comme Bucarest et Cluj-Napoca.</p>
                </div>
                
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <div class="text-5xl font-bold font-serif text-blue-600 dark:text-blue-400 mb-2">+4.5%</div>
                    <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Croissance PIB</h3>
                    <p class="text-gray-700 dark:text-gray-300">Une économie dynamique et l'une des croissances les plus rapides de l'Union Européenne.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <div class="text-5xl font-bold font-serif text-blue-600 dark:text-blue-400 mb-2">10%</div>
                    <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Fiscalité Attractive</h3>
                    <p class="text-gray-700 dark:text-gray-300">Un impôt forfaitaire ("cota unică") simple et compétitif sur les revenus et les dividendes.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold font-serif text-center mb-12 text-gray-900 dark:text-white">Opportunités d'Investissement</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="bg-white dark:bg-gray-700 shadow-lg rounded-lg overflow-hidden transition-transform duration-300 hover:scale-105">
                    <div class="relative">
                        <img src="https://source.unsplash.com/800x600/?bucharest,apartment,luxury" alt="Appartement de luxe à Bucarest" class="w-full h-64 object-cover">
                        <span class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded">Haut Rendement</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Penthouse, Bucarest (Primaverii)</h3>
                        <p class="text-blue-500 dark:text-blue-300 text-xl font-bold mb-4">1 200 000 €</p>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">4 Chambres • 3 Salles de bain • Vue Parc</p>
                        <a href="#" class="text-blue-600 dark:text-blue-300 hover:underline font-medium">Dossier investisseur</a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-700 shadow-lg rounded-lg overflow-hidden transition-transform duration-300 hover:scale-105">
                    <img src="https://source.unsplash.com/800x600/?cluj,modern,house" alt="Villa moderne à Cluj" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Villa Moderne, Cluj-Napoca</h3>
                        <p class="text-blue-500 dark:text-blue-300 text-xl font-bold mb-4">850 000 €</p>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">5 Chambres • 4 Salles de bain • Piscine</p>
                        <a href="#" class="text-blue-600 dark:text-blue-300 hover:underline font-medium">Dossier investisseur</a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-700 shadow-lg rounded-lg overflow-hidden transition-transform duration-300 hover:scale-105">
                    <div class="relative">
                        <img src="https://source.unsplash.com/800x600/?constanta,sea,apartment" alt="Appartement vue mer Constanta" class="w-full h-64 object-cover">
                        <span class="absolute top-4 left-4 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded">Potentiel Saisonnier</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold font-serif mb-2 text-gray-900 dark:text-white">Vue Mer, Constanța (Mamaia)</h3>
                        <p class="text-blue-500 dark:text-blue-300 text-xl font-bold mb-4">670 000 €</p>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">3 Chambres • 2 Salles de bain • Front de mer</p>
                        <a href="#" class="text-blue-600 dark:text-blue-300 hover:underline font-medium">Dossier investisseur</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <div class="py-20 bg-gray-800 dark:bg-gray-700 text-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold font-serif text-center mb-12">Un Service Dédié aux Investisseurs</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-left md:text-center">
                
                <div>
                    <div class="text-5xl font-bold font-serif text-blue-400 mb-4">01.</div>
                    <h3 class="text-2xl font-bold font-serif mb-2">Analyse & Stratégie</h3>
                    <p class="text-gray-300">Nous analysons votre projet d'investissement, définissons vos objectifs (rendement, plus-value) et ciblons les meilleurs marchés en Roumanie pour vous.</p>
                </div>
                
                <div>
                    <div class="text-5xl font-bold font-serif text-blue-400 mb-4">02.</div>
                    <h3 class="text-2xl font-bold font-serif mb-2">Sourcing & Négociation</h3>
                    <p class="text-gray-300">Nous activons notre réseau local pour trouver les biens (off-market inclus) qui correspondent à vos critères et négocions le meilleur prix en votre nom.</p>
                </div>

                <div>
                    <div class="text-5xl font-bold font-serif text-blue-400 mb-4">03.</div>
                    <h3 class="text-2xl font-bold font-serif mb-2">Accompagnement Juridique</h3>
                    <p class="text-gray-300">Nous vous guidons à travers les aspects légaux et fiscaux de l'achat en Roumanie, de la création de société (SRL) à la signature finale chez le notaire.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="py-20 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold font-serif text-center mb-12 text-gray-900 dark:text-white">Marchés Clés en Roumanie</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <a href="#" class="relative rounded-lg overflow-hidden h-80 group">
                    <img src="https://source.unsplash.com/600x800/?bucharest" alt="Bucarest" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-6">
                        <h3 class="text-white text-3xl font-bold font-serif">Bucarest</h3>
                    </div>
                </a>
                
                <a href="#" class="relative rounded-lg overflow-hidden h-80 group">
                    <img src="https://source.unsplash.com/600x800/?cluj" alt="Cluj-Napoca" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-6">
                        <h3 class="text-white text-3xl font-bold font-serif">Cluj-Napoca</h3>
                    </div>
                </a>

                <a href="#" class="relative rounded-lg overflow-hidden h-80 group">
                    <img src="https://source.unsplash.com/600x800/?constanta" alt="Constanța" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-6">
                        <h3 class="text-white text-3xl font-bold font-serif">Constanța</h3>
                    </div>
                </a>

                <a href="#" class="relative rounded-lg overflow-hidden h-80 group">
                    <img src="https://source.unsplash.com/600x800/?brasov" alt="Brașov" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-6">
                        <h3 class="text-white text-3xl font-bold font-serif">Brașov</h3>
                    </div>
                </a>

            </div>
        </div>
    </div>


    <div class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-4xl font-bold font-serif text-center mb-12 text-gray-900 dark:text-white">Ce disent nos investisseurs</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="bg-white dark:bg-gray-700 p-8 rounded-lg shadow-lg">
                    <blockquote class="text-lg text-gray-700 dark:text-gray-300 italic mb-4">
                        "Imosync a géré notre premier achat à Bucarest de A à Z. Leur connaissance du marché local et des démarches juridiques est inestimable. Nous avons acheté en toute confiance."
                    </blockquote>
                    <footer class="font-bold text-gray-900 dark:text-white">— J. Lefèvre, Lyon</footer>
                </div>

                <div class="bg-white dark:bg-gray-700 p-8 rounded-lg shadow-lg">
                    <blockquote class="text-lg text-gray-700 dark:text-gray-300 italic mb-4">
                        "Nous cherchions un bien à haut rendement. L'équipe d'Imosync nous a trouvé un appartement à Cluj avant même qu'il ne soit sur le marché. Service 5 étoiles."
                    </blockquote>
                    <footer class="font-bold text-gray-900 dark:text-white">— S. Martin, Bruxelles</footer>
                </div>

            </div>
        </div>
    </div>

    <div class="py-20 bg-gray-800 dark:bg-gray-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold font-serif mb-4">Vous souhaitez vendre votre bien ?</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">Notre réseau international d'acheteurs qualifiés est la clé d'une vente réussie au meilleur prix.</p>
            <a href="/contact" class="inline-block bg-white text-blue-700 font-bold py-3 px-8 rounded-lg text-lg transition duration-300 hover:bg-gray-200">
                Demander une estimation
            </a>
        </div>
    </div>

@endsection