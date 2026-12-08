<?php

namespace App\Http\Controllers;

use App\Models\Colis;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ColisController extends Controller
{
    public function index()
    {
        
        $colis = Colis::with('commande')->latest()->paginate(10);
        return view('colis.index', compact('colis'));
    }

    public function create()
    {
        
        $commandes = Commande::all();
        return view('colis.create', compact('commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'description' => 'nullable|string',
            'poids' => 'required|numeric|min:0.1',
        ]);

        
        $reference = 'COL-' . strtoupper(Str::random(6));

        Colis::create([
            'reference' => $reference,
            'commande_id' => $request->commande_id,
            'description' => $request->description,
            'poids' => $request->poids,
            'statut' => 'CREE', 
        ]);

        return redirect()->route('colis.index')->with('success', 'Colis ajouté avec succès.');
    }
    public function edit(Colis $colis)
{
    $commandes = Commande::all();
    return view('colis.edit', compact('colis', 'commandes'));
}

public function update(Request $request, Colis $colis)
{
    $request->validate([
        'commande_id' => 'required|exists:commandes,id',
        'description' => 'nullable|string',
        'poids' => 'required|numeric|min:0.1',
        'statut' => 'required|in:CREE,PRIS_EN_CHARGE,EN_TRANSIT,ARRIVE_AGENCE,EN_LIVRAISON,LIVRE,ECHEC_LIVRAISON,ANNULE',
    ]);

    
    if ($colis->statut === 'LIVRE' && $request->statut !== 'LIVRE') {
        return back()->with('error', 'Un colis livré ne peut plus changer de statut (RM05).');
    }

    $colis->update($request->all());

    return redirect()->route('colis.index')->with('success', 'Colis modifié avec succès.');
}

public function destroy(Colis $colis)
{
    $colis->delete();
    return redirect()->route('colis.index')->with('success', 'Colis supprimé avec succès.');
}
}