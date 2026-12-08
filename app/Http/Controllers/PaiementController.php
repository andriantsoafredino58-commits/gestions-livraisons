<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('commande')->latest()->paginate(10);
        return view('paiements.index', compact('paiements'));
    }

   public function create()
{
    $user = auth()->user();
    
    if ($user->role === 'client') {
        // Un client ne voit que ses propres commandes non totalement payées
        $commandes = Commande::where('client_id', $user->client->id)
            ->where('statut', '!=', 'ANNULEE')
            ->get();
    } else {
        
        $commandes = Commande::where('statut', '!=', 'ANNULEE')->get();
    }
    
    return view('paiements.create', compact('commandes'));
}

    public function store(Request $request)
    {
        $commande = Commande::findOrFail($request->commande_id);
$user = auth()->user();


if ($user->role === 'client' && $commande->client_id !== $user->client->id) {
    abort(403, 'Vous ne pouvez pas payer la commande d\'un autre client.');
}
        $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'montant' => 'required|numeric|min:1',
            'mode' => 'required|in:ESPECES,MOBILE_MONEY,CARTE,PAIEMENT_LIVRAISON',
        ]);

        $commande = Commande::findOrFail($request->commande_id);

        
        $totalDejaPaye = Paiement::where('commande_id', $commande->id)
            ->whereIn('statut', ['PAYE', 'PARTIEL'])
            ->sum('montant');

        if (($totalDejaPaye + $request->montant) > $commande->montant) {
            return back()->withErrors(['montant' => 'Le montant total des paiements dépasse le montant de la commande (' . $commande->montant . ' Ar).'])->withInput();
        }

        // Génération de la référence
        $reference = 'PAY-' . strtoupper(Str::random(6));

        Paiement::create([
            'commande_id' => $commande->id,
            'montant' => $request->montant,
            'mode' => $request->mode,
            'date' => now(),
            'statut' => 'PAYE',
            'reference' => $reference,
        ]);

        return redirect()->route('paiements.index')->with('success', 'Paiement enregistré avec succès.');
    }
    
}