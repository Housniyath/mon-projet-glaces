<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom', 'description', 'prix', 'image',
        'categorie', 'toppings', 'disponible', 'coup_de_coeur'
    ];

    protected $casts = [
        'toppings'     => 'array',
        'disponible'   => 'boolean',
        'coup_de_coeur'=> 'boolean',
    ];
}