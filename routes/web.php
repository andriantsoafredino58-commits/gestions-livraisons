<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::resource('clients', App\Http\Controllers\ClientController::class);
Route::resource('zones', App\Http\Controllers\ZoneController::class);
Route::resource('commandes', App\Http\Controllers\CommandeController::class);
Route::resource('colis', App\Http\Controllers\ColisController::class);
Route::resource('livreurs', App\Http\Controllers\LivreurController::class);
Route::resource('tournees', App\Http\Controllers\TourneeController::class);
// Espace Livreur
Route::middleware(['auth'])->prefix('livreur')->group(function () {
Route::get('/tournees', [App\Http\Controllers\LivreurEspaceController::class, 'index'])->name('livreur.index');
Route::post('/colis/{colis}/statut', [App\Http\Controllers\LivreurEspaceController::class, 'updateStatut'])->name('livreur.statut');
Route::post('/colis/{colis}/livrer', [App\Http\Controllers\LivreurEspaceController::class, 'confirmerLivraison'])->name('livreur.livrer');
});
Route::resource('paiements', App\Http\Controllers\PaiementController::class);
Route::middleware(['auth'])->prefix('client')->group(function () {
    Route::get('/mes-commandes', [App\Http\Controllers\ClientEspaceController::class, 'mesCommandes'])->name('client.commandes');
    Route::get('/commander', [App\Http\Controllers\ClientEspaceController::class, 'createCommande'])->name('client.commande.create');
    Route::post('/commander', [App\Http\Controllers\ClientEspaceController::class, 'storeCommande'])->name('client.commande.store');
}); // <-- L'ACCOLADE EST MAINTENANT ICI
Route::middleware(['auth'])->prefix('client')->group(function () {
    Route::get('/mes-commandes', [App\Http\Controllers\ClientEspaceController::class, 'mesCommandes'])->name('client.commandes');
    Route::get('/commander', [App\Http\Controllers\ClientEspaceController::class, 'createCommande'])->name('client.commande.create');
    Route::post('/commander', [App\Http\Controllers\ClientEspaceController::class, 'storeCommande'])->name('client.commande.store');
});
Route::get('/mes-commandes', [App\Http\Controllers\ClientEspaceController::class, 'mesCommandes'])->name('client.commandes');