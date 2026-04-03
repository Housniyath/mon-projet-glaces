<?php
namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::where('disponible', true);

        if ($request->filled('categorie') && $request->categorie !== 'tous') {
            $query->where('categorie', $request->categorie);
        }

        $produits = $query->get();
        $categorie = $request->get('categorie', 'tous');

        return view('shop', compact('produits', 'categorie'));
    }

    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produit', compact('produit'));
    }
}
