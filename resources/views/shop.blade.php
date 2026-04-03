@extends('layouts.app')
@section('title', 'Boutique — Glacier Délices')

@push('styles')
<style>
.shop-header {
    background: linear-gradient(135deg, #c0392b, #8B0000);
    color: white;
    text-align: center;
    padding: 2.5rem 1rem;
}
.shop-header h1 { font-family: 'Lobster', cursive; font-size: 2.2rem; }
.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    padding: 1.2rem 1rem;
    background: white;
    border-bottom: 1px solid #f0e0d8;
}
.fbtn {
    padding: 7px 18px;
    border-radius: 99px;
    border: 1.5px solid #e0b0a0;
    background: white;
    color: #888;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    text-decoration: none;
    transition: all 0.15s;
}
.fbtn:hover, .fbtn.active {
    background: #c0392b;
    border-color: #c0392b;
    color: white;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 1.25rem;
    padding: 1.5rem;
    max-width: 1100px;
    margin: 0 auto;
}
.card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    transition: transform 0.2s;
}
.card:hover { transform: translateY(-4px); }
.card-img-wrapper { position: relative; }
.card img { width: 100%; height: 210px; object-fit: cover; display: block; }
.coup-badge {
    position: absolute;
    top: 10px; left: 10px;
    background: #f39c12;
    color: white;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 99px;
}
.cat-tag {
    position: absolute;
    bottom: 8px; right: 10px;
    background: rgba(255,255,255,0.85);
    font-size: 11px;
    padding: 2px 10px;
    border-radius: 99px;
    color: #555;
}
.card-body { padding: 1rem 1.1rem 1.2rem; }
.card-name { font-family: 'Lobster', cursive; font-size: 1.15rem; color: #222; margin-bottom: 6px; }
.card-desc { font-size: 13px; color: #888; line-height: 1.65; margin-bottom: 10px; }
.toppings { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 12px; }
.topping { font-size: 11px; background: #f5f5f5; color: #777; border-radius: 99px; padding: 2px 9px; }
.card-footer { display: flex; align-items: center; justify-content: space-between; }
.price { font-size: 1.1rem; font-weight: 600; color: #c0392b; }
.add-btn {
    padding: 8px 16px;
    background: #c0392b;
    border: none;
    border-radius: 99px;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
}
.add-btn:hover { background: #96281b; }
</style>
@endpush

@section('content')

<div class="shop-header">
    <h1>🍦 Notre Boutique</h1>
    <p style="opacity:0.85;margin-top:6px;font-size:14px;">{{ $produits->count() }} délices vous attendent</p>
</div>

<div class="filters">
    <a href="{{ route('shop') }}" class="fbtn {{ $categorie === 'tous' ? 'active' : '' }}">Tout voir</a>
    <a href="{{ route('shop', ['categorie' => 'coupe']) }}" class="fbtn {{ $categorie === 'coupe' ? 'active' : '' }}">Coupes glacées</a>
    <a href="{{ route('shop', ['categorie' => 'cone']) }}" class="fbtn {{ $categorie === 'cone' ? 'active' : '' }}">Cônes élaborés</a>
    <a href="{{ route('shop', ['categorie' => 'sundae']) }}" class="fbtn {{ $categorie === 'sundae' ? 'active' : '' }}">Sundaes</a>
    <a href="{{ route('shop', ['categorie' => 'special']) }}" class="fbtn {{ $categorie === 'special' ? 'active' : '' }}">Spécial</a>
</div>

<div class="products-grid">
    @forelse($produits as $produit)
    <div class="card">
        <div class="card-img-wrapper">
            <img src="{{ asset('images/' . $produit->image) }}" alt="{{ $produit->nom }}">
            @if($produit->coup_de_coeur)
                <span class="coup-badge">Coup de Cœur</span>
            @endif
            <span class="cat-tag">{{ ucfirst($produit->categorie) }}</span>
        </div>
        <div class="card-body">
            <div class="card-name">{{ $produit->nom }}</div>
            <div class="card-desc">{{ $produit->description }}</div>
            @if($produit->toppings)
            <div class="toppings">
                @foreach($produit->toppings as $t)
                    <span class="topping">{{ $t }}</span>
                @endforeach
            </div>
            @endif
            <div class="card-footer">
                <span class="price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                <form method="POST" action="{{ route('cart.add', $produit->id) }}">
                    @csrf
                    <button type="submit" class="add-btn">+ Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <p style="color:#888;text-align:center;grid-column:1/-1;padding:2rem;">Aucun produit disponible.</p>
    @endforelse
</div>

@endsection
