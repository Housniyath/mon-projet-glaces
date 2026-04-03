<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Glacier Délices')</title>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #fff9f5; }

        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f0e0d8;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .nav-logo-icon {
            width: 40px; height: 40px;
            background: #c0392b;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: white;
        }
        .nav-logo-text {
            font-family: 'Lobster', cursive;
            font-size: 1.3rem;
            color: #222;
        }
        .nav-right { display: flex; align-items: center; gap: 16px; }
        .nav-links { display: flex; gap: 24px; list-style: none; }
        .nav-links a {
            text-decoration: none;
            color: #555;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.15s;
        }
        .nav-links a:hover, .nav-links a.active { color: #c0392b; }
        .cart-btn {
            position: relative;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.4rem;
            text-decoration: none;
            color: #333;
        }
        .cart-count {
            position: absolute;
            top: -6px; right: -8px;
            background: #c0392b;
            color: white;
            border-radius: 50%;
            width: 18px; height: 18px;
            font-size: 11px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }
        .hamburger { display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; }

        /* ===== MOBILE MENU ===== */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 75%; max-width: 320px;
            height: 100vh;
            background: #fff9f5;
            z-index: 200;
            padding: 2rem 1.5rem;
            flex-direction: column;
            gap: 0;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .mobile-menu-title { font-family: 'Lobster', cursive; font-size: 1.4rem; color: #c0392b; }
        .close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; }
        .mobile-nav-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.2rem;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .mobile-nav-link.active { background: #fce8e3; color: #c0392b; }
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 199;
        }
        .mobile-menu-overlay.open { display: block; }
        .mobile-socials { margin-top: auto; padding-top: 2rem; border-top: 1px solid #f0e0d8; }
        .mobile-socials p { font-size: 13px; color: #888; margin-bottom: 12px; }
        .social-icons { display: flex; gap: 16px; }
        .social-icons a { font-size: 1.3rem; color: #555; text-decoration: none; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin: 1rem auto;
            max-width: 900px;
            font-size: 14px;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #4caf50; }
        .alert-error   { background: #ffebee; color: #c62828; border-left: 4px solid #ef5350; }

        /* ===== FOOTER ===== */
        footer {
            background: #fff9f5;
            border-top: 1px solid #f0e0d8;
            padding: 3rem 1.5rem 1.5rem;
            margin-top: 4rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1100px;
            margin: 0 auto 2rem;
        }
        .footer-brand h3 { font-family: 'Lobster', cursive; font-size: 1.4rem; color: #c0392b; }
        .footer-brand p { font-size: 13px; color: #888; margin-top: 6px; line-height: 1.6; }
        .footer-section h4 { font-size: 12px; font-weight: 600; letter-spacing: 1px; color: #555; margin-bottom: 12px; text-transform: uppercase; }
        .footer-section ul { list-style: none; }
        .footer-section ul li { margin-bottom: 8px; }
        .footer-section ul li a { text-decoration: none; font-size: 14px; color: #888; transition: color 0.15s; }
        .footer-section ul li a:hover { color: #c0392b; }
        .newsletter-form { display: flex; flex-direction: column; gap: 8px; }
        .newsletter-form input {
            padding: 10px 14px;
            border: 1px solid #f0e0d8;
            border-radius: 99px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            background: white;
        }
        .newsletter-form button {
            padding: 10px;
            background: #c0392b;
            border: none;
            border-radius: 99px;
            color: white;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            cursor: pointer;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #f0e0d8;
            font-size: 12px;
            color: #aaa;
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">
        <div class="nav-logo-icon">🍨</div>
        <span class="nav-logo-text">Glacier Délices</span>
    </a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop*') ? 'active' : '' }}">Boutique</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
    <div class="nav-right">
        <a href="{{ route('cart') }}" class="cart-btn">
            🛒
            @php $panierCount = collect(session('panier', []))->sum('quantite'); @endphp
            @if($panierCount > 0)
                <span class="cart-count">{{ $panierCount }}</span>
            @endif
        </a>
        <button class="hamburger" onclick="openMenu()">☰</button>
    </div>
</nav>

{{-- MOBILE MENU --}}
<div class="mobile-menu-overlay" id="overlay" onclick="closeMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <span class="mobile-menu-title">Menu</span>
        <button class="close-btn" onclick="closeMenu()">✕</button>
    </div>
    <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil <span>›</span></a>
    <a href="{{ route('shop') }}" class="mobile-nav-link {{ request()->routeIs('shop*') ? 'active' : '' }}">Boutique <span>›</span></a>
    <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact <span>›</span></a>
    <div class="mobile-socials">
        <p>Suivez-nous</p>
        <div class="social-icons">
            <a href="#">📷</a>
            <a href="#">📘</a>
            <a href="#">📌</a>
        </div>
    </div>
</div>

{{-- ALERTS --}}
@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">⚠ {{ session('error') }}</div>
@endif

{{-- CONTENU --}}
@yield('content')

{{-- FOOTER --}}
<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <h3>Glacier Délices</h3>
            <p>Des glaces artisanales gourmandes, préparées avec passion à Cotonou.</p>
            <div style="display:flex;gap:12px;margin-top:12px;">
                <a href="#" style="color:#888;text-decoration:none;font-size:1.3rem;">📷</a>
                <a href="#" style="color:#888;text-decoration:none;font-size:1.3rem;">📘</a>
                <a href="#" style="color:#888;text-decoration:none;font-size:1.3rem;">📌</a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Collections</h4>
            <ul>
                <li><a href="{{ route('shop', ['categorie' => 'coupe']) }}">Coupes glacées</a></li>
                <li><a href="{{ route('shop', ['categorie' => 'cone']) }}">Cônes élaborés</a></li>
                <li><a href="{{ route('shop', ['categorie' => 'sundae']) }}">Sundaes</a></li>
                <li><a href="{{ route('shop', ['categorie' => 'special']) }}">Spécial</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Aide & Support</h4>
            <ul>
                <li><a href="{{ route('contact') }}">Contactez-nous</a></li>
                <li><a href="#">Livraison</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Newsletter</h4>
            <p style="font-size:13px;color:#888;margin-bottom:10px;">Recevez nos offres exclusives.</p>
            <div class="newsletter-form">
                <input type="email" placeholder="Votre email">
                <button>S'abonner</button>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        © {{ date('Y') }} Glacier Délices — Cotonou, Bénin. Tous droits réservés.
    </div>
</footer>

<script>
function openMenu() {
    document.getElementById('mobileMenu').classList.add('open');
    document.getElementById('overlay').classList.add('open');
}
function closeMenu() {
    document.getElementById('mobileMenu').classList.remove('open');
    document.getElementById('overlay').classList.remove('open');
}
</script>
@stack('scripts')
</body>
</html>
