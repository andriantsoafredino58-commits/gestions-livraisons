<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::paginate(10);
        return view('zones.index', compact('zones'));
    }

    public function create()
    {
        return view('zones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:zones',
            'description' => 'nullable|string',
            'tarif_base' => 'required|numeric|min:0',
            'statut' => 'required|in:ACTIF,INACTIF',
        ]);

        Zone::create($request->all());

        return redirect()->route('zones.index')->with('success', 'Zone créée avec succès.');
    }
    public function edit(Zone $zone)
{
    return view('zones.edit', compact('zone'));
}

public function update(Request $request, Zone $zone)
{
    $request->validate([
        'nom' => 'required|string|max:255|unique:zones,nom,' . $zone->id,
        'description' => 'nullable|string',
        'tarif_base' => 'required|numeric|min:0',
        'statut' => 'required|in:ACTIF,INACTIF',
    ]);

    $zone->update($request->all());

    return redirect()->route('zones.index')->with('success', 'Zone modifiée avec succès.');
}

public function destroy(Zone $zone)
{
    // Vérification de sécurité : on ne supprime pas une zone qui a des commandes
    if ($zone->commandes()->count() > 0) {
        return redirect()->route('zones.index')->with('error', 'Impossible de supprimer cette zone car elle est liée à des commandes.');
    }

    $zone->delete();
    return redirect()->route('zones.index')->with('success', 'Zone supprimée avec succès.');
}
}