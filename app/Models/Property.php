<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'titlu',
        'descriere',
        'pret',
        'poza_principala',
        'tip_tranzactie',
        'locatie',
        'tip_proprietate',
        'suprafata',
        'camere',
        'bai',
        'etaj',
        'caracteristici',
        'adresa_exacta',
        'publicat',
    ];

    protected $casts = [
        'caracteristici' => 'array',
    ];
}