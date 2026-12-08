<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Colis;
use App\Models\Livreur;
use App\Models\Paiement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
{
    $user = auth()->user();

    // Si c'est un livreur
    if ($user->role === 'livreur') {
        // S'il n'a pas de profil livreur, on le crée à la volée
        if (!$user->livreur) {
            \App\Models\Livreur::create([
                'user_id' => $user->id,
                'nom' => $user->name,
                'prenom' => '',
                'telephone' => '0340000000',
                'email' => $user->email,
                'type_vehicule' => 'MOTO',
                'numero_vehicule' => 'MOTO-TEMP',
                'statut' => 'ACTIF',
                'date_inscription' => now(),
            ]);
            $user->refresh();
        }
        return redirect()->route('livreur.index');
    }

    // Si c'est un client
    if ($user->role === 'client') {
        if (!$user->client) {
            \App\Models\Client::create([
                'user_id' => $user->id,
                'nom' => $user->name,
                'prenom' => '',
                'telephone' => '0340000000',
                'email' => $user->email,
                'adresse' => 'Adresse par défaut',
                'statut' => 'ACTIF',
            ]);
            $user->refresh();
        }
        $mesCommandes = \App\Models\Commande::where('client_id', $user->client->id)->count();
        return view('dashboard_client', compact('mesCommandes'));
    }

    // Si c'est un admin/agent
    $totalClients = \App\Models\Client::count();
    $totalLivreurs = \App\Models\Livreur::count();
    $totalCommandes = \App\Models\Commande::count();
    $montantTotal = \App\Models\Paiement::where('statut', 'PAYE')->sum('montant');

    return view('dashboard', compact('totalClients', 'totalLivreurs', 'totalCommandes', 'montantTotal'));
}
}