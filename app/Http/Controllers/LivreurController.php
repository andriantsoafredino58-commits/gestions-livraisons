<?php

namespace App\Http\Controllers;

use App\Models\Livreur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LivreurController extends Controller
{
    public function index()
    {
        $livreurs = Livreur::paginate(10);
        return view('livreurs.index', compact('livreurs'));
    }

    public function create()
    {
        return view('livreurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'type_vehicule' => 'required|in:MOTO,VOITURE,CAMION,AUTRE',
            'numero_vehicule' => 'required|string',
            'password' => 'required|min:8',
        ]);

        // 1. Création de l'utilisateur pour la connexion
        $user = User::create([
            'name' => $request->nom . ' ' . $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'livreur',
        ]);

        // 2. Création du profil livreur
        Livreur::create([
            'user_id' => $user->id,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'type_vehicule' => $request->type_vehicule,
            'numero_vehicule' => $request->numero_vehicule,
            'statut' => 'ACTIF',
            'date_inscription' => now(),
        ]);

        return redirect()->route('livreurs.index')->with('success', 'Livreur ajouté avec succès.');
    }
    public function edit(Livreur $livreur)
{
    return view('livreurs.edit', compact('livreur'));
}

public function update(Request $request, Livreur $livreur)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'type_vehicule' => 'required|in:MOTO,VOITURE,CAMION,AUTRE',
        'numero_vehicule' => 'required|string',
        'statut' => 'required|in:ACTIF,INACTIF,INDISPONIBLE',
    ]);

    $livreur->update($request->all());

    return redirect()->route('livreurs.index')->with('success', 'Livreur modifié avec succès.');
}

public function destroy(Livreur $livreur)
{
    // On supprime l'utilisateur lié (ce qui supprimera le livreur en cascade)
    if ($livreur->user) {
        $livreur->user->delete();
    } else {
        $livreur->delete();
    }

    return redirect()->route('livreurs.index')->with('success', 'Livreur supprimé avec succès.');
}
}