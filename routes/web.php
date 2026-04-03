<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Boutique
Route::get('/boutique', [ShopController::class, 'index'])->name('shop');
Route::get('/boutique/{id}', [ShopController::class, 'show'])->name('shop.show');

// Panier
Route::get('/panier', [CartController::class, 'index'])->name('cart');
Route::post('/panier/ajouter/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/panier/retirer/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/panier/commander', [CartController::class, 'commander'])->name('cart.commander');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

