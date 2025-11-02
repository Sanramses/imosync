<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property; // <-- ASIGURĂ-TE CĂ ACEASTĂ LINIE EXISTĂ

class PropertyController extends Controller
{
    /**
     * Afișează o listă cu toate proprietățile.
     */
    public function index()
    {
        // LOGICA PENTRU PAGINA ADMIN
        $properties = Property::latest()->get();
        return view('admin.properties.index', compact('properties'));
    }

    /**
     * Afișează formularul pentru a crea o proprietate nouă.
     */
    public function create()
    {
        // LOGICA PENTRU A AFIȘA FORMULARUL
        return view('admin.properties.create');
    }

    /**
     * Salvează proprietatea nouă în baza de date.
     */
    public function store(Request $request)
    {
        // LOGICA PENTRU A SALVA ÎN BAZA DE DATE
        
        // 1. VALIDAREA DATELOR
        $validatedData = $request->validate([
            'titlu' => 'required|string|max:255',
            'descriere' => 'required|string',
            'pret' => 'required|numeric|min:0',
            'poza_principala' => 'nullable|url',
            'tip_tranzactie' => 'required|in:vente,location',
            'locatie' => 'required|string',
            'tip_proprietate' => 'required|string',
            'suprafata' => 'required|integer|min:0',
            'camere' => 'required|integer|min:0',
            'bai' => 'required|integer|min:0',
            'etaj' => 'nullable|string',
            'adresa_exacta' => 'nullable|string|max:255',
            'caracteristici' => 'nullable|array'
        ]);

        // 2. CREAREA PROPRIETĂȚII
        Property::create($validatedData);

        // 3. REDIRECȚIONAREA
        return redirect()->route('properties.index')->with('success', 'Proprietate adăugată cu succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Momentan gol
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Momentan gol
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Momentan gol
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Momentan gol
    }
}
