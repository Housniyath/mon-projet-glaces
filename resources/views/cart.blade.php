@extends('layouts.app')
@section('title', 'Panier — Glacier Délices')

@section('content')
<div style="max-width:700px;margin:2rem auto;padding:0 1.5rem;">
    <h1 style="font-family:'Lobster',cursive;font-size:2rem;margin-bottom:1.5rem;">🛒 Mon Panier</h1>

    @if(empty($panier))
        <div style="text-align:center;padding:3rem;color:#888;">
            <p style="font-size:3rem;margin-bottom:1rem;">🍦</p>
            <p>Votre panier est vide.</p>
            <a href="{{ route('shop') }}" style="display:inline-block;margin-top:1rem;padding:12px 24px;background:#c0392b;color:white;border-radius:99px;text-decoration:none;font-weight:500;">Voir la boutique</a>
        </div>
    @else
        {{-- Articles --}}
        @foreach($panier as $item)
        <div style="background:white;border-radius:12px;padding:1rem;display:flex;align-items:center;gap:1rem;margin-bottom:12px;box-shadow:0 1px 8px rgba(0,0,0,0.06);">
            <img src="{{ asset('images/' . $item['image']) }}" style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
            <div style="flex:1;">
                <div style="font-weight:600;color:#222;">{{ $item['nom'] }}</div>
                <div style="font-size:13px;color:#888;">{{ number_format($item['prix'], 0, ',', ' ') }} FCFA × {{ $item['quantite'] }}</div>
            </div>
            <div style="font-weight:600;color:#c0392b;">{{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA</div>
            <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;cursor:pointer;color:#ccc;font-size:1.2rem;">✕</button>
            </form>
        </div>
        @endforeach

        {{-- Total --}}
        <div style="background:white;border-radius:12px;padding:1.2rem;box-shadow:0 1px 8px rgba(0,0,0,0.06);margin-bottom:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-weight:600;font-size:1.1rem;">Total</span>
                <span style="font-size:1.3rem;font-weight:700;color:#c0392b;">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        {{-- Formulaire commande --}}
        <div style="background:white;border-radius:16px;padding:1.5rem;box-shadow:0 1px 8px rgba(0,0,0,0.06);">
            <h2 style="font-family:'Lobster',cursive;font-size:1.3rem;margin-bottom:1rem;">Vos informations</h2>
            <form method="POST" action="{{ route('cart.commander') }}">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="font-size:13px;color:#888;display:block;margin-bottom:4px;">Nom complet *</label>
                    <input type="text" name="nom_client" required style="width:100%;padding:10px 14px;border:1px solid #f0e0d8;border-radius:8px;font-family:'Poppins',sans-serif;font-size:14px;" placeholder="Votre nom">
                </div>
                <div style="margin-bottom:12px;">
                    <label style="font-size:13px;color:#888;display:block;margin-bottom:4px;">Téléphone *</label>
                    <input type="tel" name="telephone" required style="width:100%;padding:10px 14px;border:1px solid #f0e0d8;border-radius:8px;font-family:'Poppins',sans-serif;font-size:14px;" placeholder="+229 ...">
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="font-size:13px;color:#888;display:block;margin-bottom:4px;">Email (optionnel)</label>
                    <input type="email" name="email" style="width:100%;padding:10px 14px;border:1px solid #f0e0d8;border-radius:8px;font-family:'Poppins',sans-serif;font-size:14px;" placeholder="votre@email.com">
                </div>
                <button type="submit" style="width:100%;padding:14px;background:#c0392b;border:none;border-radius:99px;color:white;font-family:'Poppins',sans-serif;font-weight:600;font-size:15px;cursor:pointer;">
                    Confirmer ma commande →
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
```

---

## ÉTAPE 12 — Vue Contact

**Fichier :** `resources/views/contact.blade.php`

```html
@extends('layouts.app')
@section('title', 'Contact — Glacier Délices')

@section('content')
<div style="background:linear-gradient(135deg,#c0392b,#8B0000);color:white;padding:3rem 1.5rem 2rem;text-align:left;">
    <div style="max-width:700px;margin:0 auto;">
        <h1 style="font-family:'Lobster',cursive;font-size:2.5rem;line-height:1.2;">Restons en Contact</h1>
        <p style="opacity:0.85;margin-top:12px;font-size:15px;line-height:1.7;">
            Une question sur une commande ? Envie d'un dessert sur mesure ?<br>Notre équipe est là pour vous !
        </p>
        <div style="display:flex;align-items:center;gap:10px;margin-top:1.5rem;">
            <span style="font-size:1.5rem;">📱</span>
            <div>
                <div style="font-weight:600;">WhatsApp / Téléphone</div>
                <div style="opacity:0.85;font-size:14px;">+229 XX XX XX XX</div>
            </div>
        </div>
    </div>
</div>

<div style="max-width:700px;margin:2rem auto;padding:0 1.5rem;">
    <div style="background:white;border-radius:20px;padding:2rem;box-shadow:0 2px 16px rgba(0,0,0,0.08);">
        <form method="POST" action="{{ route('contact.send') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:12px;letter-spacing:1px;color:#888;text-transform:uppercase;display:block;margin-bottom:6px;">Prénom</label>
                    <input type="text" name="prenom" required style="width:100%;padding:12px 14px;border:1px solid #f0e0d8;border-radius:12px;font-family:'Poppins',sans-serif;font-size:14px;" placeholder="Jane">
                    @error('prenom')<span style="color:#c0392b;font-size:12px;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label style="font-size:12px;letter-spacing:1px;color:#888;text-transform:uppercase;display:block;margin-bottom:6px;">Email</label>
                    <input type="email" name="email" required style="width:100%;padding:12px 14px;border:1px solid #f0e0d8;border-radius:12px;font-family:'Poppins',sans-serif;font-size:14px;" placeholder="jane@email.com">
                    @error('email')<span style="color:#c0392b;font-size:12px;">{{ $message }}</span>@enderror
                </div>
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="font-size:12px;letter-spacing:1px;color:#888;text-transform:uppercase;display:block;margin-bottom:6px;">Message</label>
                <textarea name="message" required rows="5" style="width:100%;padding:12px 14px;border:1px solid #f0e0d8;border-radius:12px;font-family:'Poppins',sans-serif;font-size:14px;resize:vertical;" placeholder="Comment pouvons-nous vous aider ?"></textarea>
                @error('message')<span style="color:#c0392b;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <button type="submit" style="width:100%;padding:14px;background:#c0392b;border:none;border-radius:99px;color:white;font-family:'Poppins',sans-serif;font-weight:600;font-size:15px;cursor:pointer;">
                Envoyer le Message
            </button>
        </form>
    </div>
</div>
@endsection
