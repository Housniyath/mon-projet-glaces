<?php
namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $panier = session('panier', []);
        $total = array_sum(array_map(fn($item) => $item['prix'] * $item['quantite'], $panier));
        return view('cart', compact('panier', 'total'));
    }

    // Ajouter au panier
    public function add(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);
        $panier = session('panier', []);

        if (isset($panier[$id])) {
            $panier[$id]['quantite']++;
        } else {
            $panier[$id] = [
                'id'       => $produit->id,
                'nom'      => $produit->nom,
                'prix'     => $produit->prix,
                'image'    => $produit->image,
                'quantite' => 1,
            ];
        }

        session(['panier' => $panier]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count'   => array_sum(array_column($panier, 'quantite')),
                'message' => $produit->nom . ' ajouté au panier !'
            ]);
        }

        return back()->with('success', $produit->nom . ' ajouté au panier !');
    }

    // Retirer du panier
    public function remove($id)
    {
        $panier = session('panier', []);
        unset($panier[$id]);
        session(['panier' => $panier]);
        return back()->with('success', 'Article retiré du panier.');
    }

    // Passer la commande
    public function commander(Request $request)
    {
        $request->validate([
            'nom_client' => 'required|string|max:100',
            'telephone'  => 'required|string|max:20',
            'email'      => 'nullable|email',
        ]);

        $panier = session('panier', []);

        if (empty($panier)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        $total = array_sum(array_map(fn($item) => $item['prix'] * $item['quantite'], $panier));

        Commande::create([
            'nom_client' => $request->nom_client,
            'telephone'  => $request->telephone,
            'email'      => $request->email,
            'articles'   => array_values($panier),
            'total'      => $total,
            'statut'     => 'en_attente',
        ]);

        session()->forget('panier');

        return redirect()->route('home')
                         ->with('success', 'Commande passée avec succès ! Nous vous contacterons bientôt.');
    }
}