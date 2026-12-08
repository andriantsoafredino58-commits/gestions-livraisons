<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        
        $clients = Client::with('user')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'adresse' => 'required|string',
            'password' => 'required|min:8',
        ]);

        
        $user = User::create([
            'name' => $request->nom . ' ' . $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client',
        ]);

        
        Client::create([
            'user_id' => $user->id,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'statut' => 'ACTIF',
        ]);

        return redirect()->route('clients.index')->with('success', 'Client créé avec succès.');
    }
public function edit(Client $client)
{
    return view('clients.edit', compact('client'));
}

public function update(Request $request, Client $client)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'adresse' => 'required|string',
        'statut' => 'required|in:ACTIF,INACTIF',
    ]);

    $client->update($request->all());

    return redirect()->route('clients.index')->with('success', 'Client modifié avec succès.');
}

public function destroy(Client $client)
{
    
    if ($client->user) {
        $client->user->delete();
    } else {
        $client->delete();
    }

    return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès.');
}
    
}