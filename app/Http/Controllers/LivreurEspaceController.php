<?php

namespace App\Http\Controllers;

use App\Models\Tournee;
use App\Models\Colis;
use App\Models\HistoriqueColis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LivreurEspaceController extends Controller
{
    // Affiche les tournées du livreur connecté
    public function index()
    {
        // On récupère le profil livreur lié à l'utilisateur connecté
        $livreur = Auth::user()->livreur;
        
        if (!$livreur) {
            return redirect('/dashboard')->with('error', 'Vous n\'êtes pas un livreur.');
        }

        // On récupère ses tournées avec les colis associés
        $tournees = Tournee::with('colis.commande')
            ->where('livreur_id', $livreur->id)
            ->whereIn('statut', ['PLANIFIEE', 'EN_COURS'])
            ->get();

        return view('livreur.index', compact('tournees'));
    }

    // Met à jour le statut d'un colis
    public function updateStatut(Request $request, Colis $colis)
    {
        $request->validate([
            'statut' => 'required|in:PRIS_EN_CHARGE,EN_TRANSIT,ARRIVE_AGENCE,EN_LIVRAISON,LIVRE,ECHEC_LIVRAISON'
        ]);

        // Règle RM05 : Un colis LIVRÉ ne peut plus changer de statut
        if ($colis->statut === 'LIVRE') {
            return back()->with('error', 'Un colis livré ne peut plus être modifié.');
        }

        $ancienStatut = $colis->statut;
        $colis->update(['statut' => $request->statut]);

        // Règle RM06 : Enregistrer dans l'historique
        HistoriqueColis::create([
            'colis_id' => $colis->id,
            'user_id' => Auth::id(),
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $request->statut,
        ]);

        return back()->with('success', 'Statut du colis mis à jour avec succès.');
    }

    // Confirmer la livraison (avec preuve)
    public function confirmerLivraison(Request $request, Colis $colis)
    {
        $request->validate([
            'recepteur_nom' => 'required|string|max:255',
            'commentaire' => 'nullable|string',
        ]);

        if ($colis->statut === 'LIVRE') {
            return back()->with('error', 'Ce colis est déjà livré.');
        }

        // 1. Mettre à jour le statut
        $ancienStatut = $colis->statut;
        $colis->update(['statut' => 'LIVRE']);

        // 2. Créer la preuve de livraison
        \App\Models\PreuveLivraison::create([
            'colis_id' => $colis->id,
            'date_livraison' => now(),
            'recepteur_nom' => $request->recepteur_nom,
            'commentaire' => $request->commentaire,
        ]);

        // 3. Historique
        HistoriqueColis::create([
            'colis_id' => $colis->id,
            'user_id' => Auth::id(),
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => 'LIVRE',
        ]);

        return back()->with('success', 'Livraison confirmée avec succès.');
    }
}