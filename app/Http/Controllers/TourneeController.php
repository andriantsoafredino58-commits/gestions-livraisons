<?php

namespace App\Http\Controllers;

use App\Models\Tournee;
use App\Models\Livreur;
use App\Models\Colis;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourneeController extends Controller
{
    public function index()
    {
        $tournees = Tournee::with('livreur')->latest()->paginate(10);
        return view('tournees.index', compact('tournees'));
    }

    public function create()
    {
        // On ne peut affecter qu'à un livreur ACTIF (RM02)
        $livreurs = Livreur::where('statut', 'ACTIF')->get();
        
        // On ne peut affecter que des colis qui ne sont pas encore livrés ou annulés
        $colis = Colis::whereIn('statut', ['CREE', 'PRIS_EN_CHARGE', 'EN_TRANSIT'])->get();
        
        return view('tournees.create', compact('livreurs', 'colis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'livreur_id' => 'required|exists:livreurs,id',
            'date' => 'required|date',
            'heure_depart' => 'required',
            'colis' => 'required|array', // On reçoit un tableau de cases cochées
            'colis.*' => 'exists:colis,id',
        ]);

        // Génération de la référence
        $reference = 'TRN-' . strtoupper(Str::random(6));

        // 1. Création de la tournée
        $tournee = Tournee::create([
            'reference' => $reference,
            'livreur_id' => $request->livreur_id,
            'date' => $request->date,
            'heure_depart' => $request->heure_depart,
            'statut' => 'PLANIFIEE',
        ]);

        // 2. Affectation des colis (RM04 : on utilise sync pour éviter les doublons)
        $tournee->colis()->sync($request->colis);

        return redirect()->route('tournees.index')->with('success', 'Tournée créée et colis affectés.');
    }
}