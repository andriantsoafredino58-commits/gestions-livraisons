<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientEspaceController extends Controller
{
    public function mesCommandes()
{
    $user = Auth::user();
    
    // Si l'utilisateur n'a pas de profil client, on le crée à la volée !
    if (!$user->client) {
        \App\Models\Client::create([
            'user_id' => $user->id,
            'nom' => explode(' ', $user->name)[0] ?? 'Client',
            'prenom' => explode(' ', $user->name)[1] ?? '',
            'telephone' => '0340000000', // Valeur par défaut
            'email' => $user->email,
            'adresse' => 'Adresse par défaut',
            'statut' => 'ACTIF',
        ]);
        
        // On recharge la relation
        $user->load('client');
    }

    // On récupère uniquement les commandes de ce client
    $commandes = Commande::with(['zone', 'colis'])
        ->where('client_id', $user->client->id)
        ->latest()
        ->get();

    return view('client.commandes', compact('commandes'));
}
    public function createCommande()
{
    $zones = \App\Models\Zone::where('statut', 'ACTIF')->get();
    return view('client.commande_create', compact('zones'));
}

public function storeCommande(Request $request)
{
    $request->validate([
        'zone_id' => 'required|exists:zones,id',
        'adresse_destination' => 'required|string',
        'destinataire_nom' => 'required|string|max:255', 
        'destinataire_telephone' => 'required|string|max:20', 
        'type_livraison' => 'required|in:STANDARD,EXPRESS',
        'priorite' => 'required|in:NORMALE,URGENTE',
        'colis' => 'required|array', 
    ]);

    
    $zone = \App\Models\Zone::findOrFail($request->zone_id);
    $montant = $zone->tarif_base;
    if ($request->type_livraison === 'EXPRESS') $montant *= 1.5;
    if ($request->priorite === 'URGENTE') $montant *= 1.2;


    $commande = \App\Models\Commande::create([
        'reference' => 'CMD-' . strtoupper(\Illuminate\Support\Str::random(6)),
        'client_id' => auth()->user()->client->id,
        'zone_id' => $request->zone_id,
        'date' => now(),
        'adresse_depart' => 'Entrepôt Central',
        'adresse_destination' => $request->adresse_destination,
        'destinataire_nom' => $request->destinataire_nom, 
        'destinataire_telephone' => $request->destinataire_telephone, 
        'type_livraison' => $request->type_livraison,
        'priorite' => $request->priorite,
        'montant' => $montant,
        'statut' => 'EN_ATTENTE',
    ]);

    
    foreach ($request->colis as $colisData) {
        \App\Models\Colis::create([
            'reference' => 'COL-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'commande_id' => $commande->id,
            'description' => $colisData['description'],
            'poids' => $colisData['poids'],
            'statut' => 'CREE',
        ]);
    }

    return redirect()->route('client.commandes')->with('success', 'Commande et colis créés avec succès !');
}
}