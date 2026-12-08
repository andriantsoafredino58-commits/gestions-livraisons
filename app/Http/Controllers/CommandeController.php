<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Zone;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommandeController extends Controller
{
   public function index(Request $request)
{
    $query = Commande::with(['client', 'zone']);

    
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('reference', 'like', "%{$search}%")
              ->orWhereHas('client', function($qClient) use ($search) {
                  $qClient->where('nom', 'like', "%{$search}%")
                          ->orWhere('prenom', 'like', "%{$search}%");
              });
        });
    }

    
    if ($request->filled('statut')) {
        $query->where('statut', $request->input('statut'));
    }

    $commandes = $query->latest()->paginate(10);
    
    
    $commandes->appends($request->all());

    return view('commandes.index', compact('commandes'));
}

    public function create()
    {
        $clients = Client::where('statut', 'ACTIF')->get();
        $zones = Zone::where('statut', 'ACTIF')->get();
        return view('commandes.create', compact('clients', 'zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'zone_id' => 'required|exists:zones,id',
            'date' => 'required|date',
            'adresse_depart' => 'required|string',
            'adresse_destination' => 'required|string',
            'type_livraison' => 'required|in:STANDARD,EXPRESS',
            'priorite' => 'required|in:NORMALE,URGENTE',
        ]);

        // RM08 : Calcul automatique du prix (Exemple simplifié basé sur le tarif de base de la zone)
        $zone = Zone::find($request->zone_id);
        $montant = $zone->tarif_base;

        // Si EXPRESS, on majore de 50%
        if ($request->type_livraison === 'EXPRESS') {
            $montant *= 1.5;
        }

        // Si URGENTE, on majore de 20%
        if ($request->priorite === 'URGENTE') {
            $montant *= 1.2;
        }

        // Générer une référence unique (ex: CMD-123456)
        $reference = 'CMD-' . strtoupper(Str::random(6));

        Commande::create([
            'reference' => $reference,
            'client_id' => $request->client_id,
            'zone_id' => $request->zone_id,
            'date' => $request->date,
            'adresse_depart' => $request->adresse_depart,
            'adresse_destination' => $request->adresse_destination,
            'type_livraison' => $request->type_livraison,
            'priorite' => $request->priorite,
            'montant' => $montant,
            'statut' => 'EN_ATTENTE',
        ]);

        return redirect()->route('commandes.index')->with('success', 'Commande créée avec succès. Montant calculé : ' . number_format($montant, 0, ',', ' ') . ' Ar');
    }
    public function show(Commande $commande)
{
    // Vérifie la permission (RM : Un client ne peut pas voir les commandes des autres)
    if (auth()->user()->role === 'client' && auth()->id() !== $commande->client->user_id) {
        abort(403, 'Accès interdit. Vous ne pouvez voir que vos propres commandes.');
    }

    return view('commandes.show', compact('commande'));
}
public function edit(Commande $commande)
{
    $clients = Client::where('statut', 'ACTIF')->get();
    $zones = Zone::where('statut', 'ACTIF')->get();
    return view('commandes.edit', compact('commande', 'clients', 'zones'));
}

public function update(Request $request, Commande $commande)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'zone_id' => 'required|exists:zones,id',
        'date' => 'required|date',
        'adresse_depart' => 'required|string',
        'adresse_destination' => 'required|string',
        'type_livraison' => 'required|in:STANDARD,EXPRESS',
        'priorite' => 'required|in:NORMALE,URGENTE',
        'statut' => 'required|in:EN_ATTENTE,CONFIRMEE,EN_PREPARATION,EN_LIVRAISON,LIVREE,ANNULEE',
    ]);

    // Recalcul du montant si la zone ou le type a changé (RM08)
    $zone = Zone::findOrFail($request->zone_id);
    $montant = $zone->tarif_base;
    if ($request->type_livraison === 'EXPRESS') $montant *= 1.5;
    if ($request->priorite === 'URGENTE') $montant *= 1.2;

    $commande->update([
        'client_id' => $request->client_id,
        'zone_id' => $request->zone_id,
        'date' => $request->date,
        'adresse_depart' => $request->adresse_depart,
        'adresse_destination' => $request->adresse_destination,
        'type_livraison' => $request->type_livraison,
        'priorite' => $request->priorite,
        'statut' => $request->statut,
        'montant' => $montant,
    ]);

    return redirect()->route('commandes.index')->with('success', 'Commande modifiée avec succès.');
}

public function destroy(Commande $commande)
{
    // On supprime la commande (les colis liés seront supprimés en cascade si la migration est bien faite)
    $commande->delete();

    return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès.');
}
}