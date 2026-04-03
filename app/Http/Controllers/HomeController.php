<?php
namespace App\Http\Controllers;

use App\Models\Produit;

class HomeController extends Controller
{
    public function index()
    {
        $coups_de_coeur = Produit::where('coup_de_coeur', true)
                                  ->where('disponible', true)
                                  ->take(3)->get();
        return view('home', compact('coups_de_coeur'));
    }
}
