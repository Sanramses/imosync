<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Aici este codul pe care l-am adăugat în interiorul funcției
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            
            // --- Câmpuri de bază ---
            $table->string('titlu'); // Ex: "Penthouse de Lux, Primaverii"
            $table->longText('descriere');
            $table->decimal('pret', 12, 2); // 12 cifre in total, 2 dupa virgula
            $table->string('poza_principala')->nullable(); // Link-ul către poza de pe card

            // --- Câmpuri pentru FILTRE (Simple) ---
            $table->string('tip_tranzactie'); // 'vente' sau 'location'
            $table->string('locatie');        // 'bucuresti', 'cluj', etc.
            $table->string('tip_proprietate'); // 'apartament', 'casa-vila', etc.

            // --- Câmpuri pentru FILTRE (Avansate) ---
            $table->integer('suprafata');      // Ex: 120 (m²)
            $table->integer('camere');         // Ex: 4
            $table->integer('bai');            // Ex: 3
            $table->string('etaj')->nullable(); // 'parter', 'ultimul_etaj', 'intermediar'
            
            // Câmp "wise" pentru caracteristici (Piscine, Neuf, etc.)
            $table->json('caracteristici')->nullable(); 

            // --- Câmpuri de Adresă și Status ---
            $table->string('adresa_exacta')->nullable();
            $table->boolean('publicat')->default(true); // Ca să poți ascunde/afișa un anunț
            
            $table->timestamps(); // Creează automat 'created_at' și 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};