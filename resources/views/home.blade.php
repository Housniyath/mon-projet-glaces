@extends('layouts.app')
@section('title', 'Accueil — Glacier Délices')

@push('styles')
<style>
.hero {
    background: linear-gradient(135deg, rgba(192,57,43,0.08), rgba(192,57,43,0.03));
    padding: 4rem 1.5rem;
    text-align: center;
}
.hero h1 {
    font-family: 'Lobster', cursive;
    font-size: clamp(2.5rem, 8vw, 4.5rem);
    line-height: 1.1;
    color: #111;
}
.hero h1 span { color: #c0392b; }
.hero p { font-size: 16px; color: #666; max-width: 500px; margin: 1rem auto 2rem; line-height: 1.7; }
.hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
.btn-primary {
    padding: 14px 28px;
    background: #c0392b;
    color: white;
    border-radius: 99px;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    transition: background 0.15s;
}
.btn-primary:hover { background: #96281b; }
.btn-secondary {
    padding: 14px 28px;
    background: white;
    color: #333;
    border-radius: 99px;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    border: 1.5px solid #ddd;
}
.section { max-width: 1100px; margin: 3rem auto; padding: 0 1.5rem; }
.section-title {
    font-family: 'Lobster', cursive;
    font-size: 1.8rem;
    color: #222;
    margin-bottom: 1.5rem;
    text-align: center;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
}
.card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    transition: transform 0.2s;
}
.card:hover { transform: translateY(-4px); }
.card img { width: 100%; height: 200px; object-fit: cover; display: block; }
.card-body { padding: 1rem 1.1rem 1.2rem; }
.card-badge {
    font-size: 11px;
    background: #FAEEDA;
    color: #854F0B;
    padding: 3px 10px;
    border-radius: 99px;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 6px;
}
.card-name { font-family: 'Lobster', cursive; font-size: 1.1rem; color: #222; margin-bottom: 6px; }
.card-desc { font-size: 13px; color: #888; line-height: 1.6; margin-bottom: 12px; }
.card-footer { display: flex; align-items: center; justify-content: space-between; }
.price { font-size: 1.1rem; font-weight: 600; color: #c0392b; }
.add-btn {
    padding: 8px 16px;
    background: #c0392b;
    border: none;
    border-radius: 99px;
    color: white;
    font-size: 13px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
}
.add-btn:hover { background: #96281b; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero">
    <div style="font-size:3rem;margin-bottom:8px;">🍨</div>
    <h1>La Gourmandise<br><span>à son Sommet</span></h1>
    <p>Coupes glacées, sundaes et cônes élaborés, préparés avec passion chaque jour à Cotonou.</p>
    <div class="hero-btns">
        <a href="{{ route('shop') }}" class="btn-primary">Découvrir la Boutique →</a>
        <a href="{{ route('contact') }}" class="btn-secondary">Nous Contacter</a>
    </div>
</section>

{{-- COUPS DE COEUR --}}
<section class="section">
    <div class="section-title">⭐ Nos Coups de Cœur</div>
    <div class="products-grid">
        @foreach($coups_de_coeur as $produit)
        <div class="card">
            <img src="{{ asset('images/' . $produit->image) }}" alt="{{ $produit->nom }}">
            <div class="card-body">
                <span class="card-badge">Coup de Cœur</span>
                <div class="card-name">{{ $produit->nom }}</div>
                <div class="card-desc">{{ Str::limit($produit->description, 90) }}</div>
                <div class="card-footer">
                    <span class="price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                    <form method="POST" action="{{ route('cart.add', $produit->id) }}">
                        @csrf
                        <button type="submit" class="add-btn">+ Ajouter</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div style="text-align:center;margin-top:2rem;">
        <a href="{{ route('shop') }}" class="btn-primary">Voir tous nos produits</a>
    </div>
</section>

@endsection
