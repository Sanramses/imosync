<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property; 

class PropertyPublicController extends Controller
{
    /**
     * Primește filtrele din homepage și returnează proprietățile filtrate.
     */
    public function index(Request $request)
    {
        // 1. Începem cu toate proprietățile publicate
        $query = Property::where('publicat', true)
                         ->orderBy('pret', 'desc'); // Ordonăm de la cel mai scump

        // 2. Aplicăm filtrele dinamice bazate pe input-ul utilizatorului (request)
        
        // Filtru: Tip Tranzacție ('vente' sau 'location') - Obligatoriu
        $query->when($request->tip_tranzactie, function ($q, $tip) {
            return $q->where('tip_tranzactie', $tip);
        });

        // Filtru: Locație (ex: 'bucuresti', 'cluj')
        $query->when($request->locatie, function ($q, $locatie) {
            return $q->where('locatie', $locatie);
        });

        // Filtru: Tip Proprietate (ex: 'apartament', 'casa-vila')
        $query->when($request->tip_proprietate, function ($q, $tip) {
            return $q->where('tip_proprietate', $tip);
        });
        
        // Filtru: Preț Maxim
        $query->when($request->pret_max, function ($q, $pret) {
            return $q->where('pret', '<=', $pret);
        });

        // Filtru: Camere Minim
        $query->when($request->camere_min, function ($q, $camere) {
            return $q->where('camere', '>=', $camere);
        });
        
        // Filtru: Băi Minim
        $query->when($request->bai_min, function ($q, $bai) {
            return $q->where('bai', '>=', $bai);
        });

        // Filtru: Suprafață Minim
        $query->when($request->surface_min, function ($q, $suprafata) {
            return $q->where('suprafata', '>=', $suprafata);
        });

        // Filtru: Etaj
        $query->when($request->etaj, function ($q, $etaj) {
            return $q->where('etaj', $etaj);
        });

        // Filtru: Caracteristici (Cele mai "wise" - check-boxes)
        $query->when($request->caracteristici, function ($q, $caracteristici) {
            foreach ($caracteristici as $caracteristica) {
                // Verifică dacă coloana JSON 'caracteristici' conține valoarea
                $q->whereJsonContains('caracteristici', $caracteristica);
            }
            return $q;
        });


        // 3. Executăm interogarea și paginăm rezultatele
        $properties = $query->paginate(9); // Afișăm 9 proprietăți pe pagină

        // 4. Returnăm view-ul 'nos-biens' (pagina de listare) cu proprietățile filtrate
        return view('nos-biens', [
            'properties' => $properties,
            'filters' => $request->all() // Trimitem și filtrele înapoi la view
        ]);
    }
}