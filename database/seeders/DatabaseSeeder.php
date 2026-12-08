<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Livreur;
use App\Models\Zone;
use App\Models\Tarif;
use App\Models\Commande;
use App\Models\Colis;
use App\Models\Tournee;
use App\Models\Paiement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer un Admin
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Créer un Agent
        User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // 3. Créer des Zones
        $zoneA = Zone::create(['nom' => 'Zone A', 'description' => 'Centre-ville', 'tarif_base' => 3000, 'statut' => 'ACTIF']);
        $zoneB = Zone::create(['nom' => 'Zone B', 'description' => 'Périphérie', 'tarif_base' => 5000, 'statut' => 'ACTIF']);
        
        // 4. Créer des Tarifs pour la Zone A (selon le poids)
        Tarif::create(['zone_id' => $zoneA->id, 'poids_min' => 0, 'poids_max' => 1, 'prix' => 3000]);
        Tarif::create(['zone_id' => $zoneA->id, 'poids_min' => 1.01, 'poids_max' => 3, 'prix' => 5000]);
        Tarif::create(['zone_id' => $zoneA->id, 'poids_min' => 3.01, 'poids_max' => 5, 'prix' => 8000]);

        // 5. Créer des Clients (via Factory qui crée aussi le User)
        $clients = Client::factory(5)->create();

        // 6. Créer des Livreurs
        $livreurs = Livreur::factory(3)->create();

        // 7. Créer des Commandes et des Colis pour chaque client
        foreach ($clients as $client) {
            $commande = Commande::create([
                'reference' => 'CMD-' . strtoupper(uniqid()),
                'client_id' => $client->id,
                'zone_id' => $zoneA->id,
                'date' => now(),
                'adresse_depart' => 'Entrepôt Central',
                'adresse_destination' => $client->adresse,
                'type_livraison' => 'STANDARD',
                'priorite' => 'NORMALE',
                'montant' => 5000,
                'statut' => 'EN_ATTENTE',
            ]);

            // Créer 1 ou 2 colis par commande
            Colis::create([
                'reference' => 'COL-' . strtoupper(uniqid()),
                'commande_id' => $commande->id,
                'description' => 'Colis de test',
                'poids' => 2.5,
                'statut' => 'CREE',
            ]);

            // Créer un paiement partiel
            Paiement::create([
                'commande_id' => $commande->id,
                'montant' => 2000,
                'mode' => 'MOBILE_MONEY',
                'date' => now(),
                'statut' => 'PAYE',
                'reference' => 'PAY-' . strtoupper(uniqid()),
            ]);
        }

        // 8. Créer une tournée pour le premier livreur avec le premier colis
        $premierColis = Colis::first();
        $premierLivreur = $livreurs->first();

        if ($premierColis && $premierLivreur) {
            $tournee = Tournee::create([
                'reference' => 'TRN-' . strtoupper(uniqid()),
                'livreur_id' => $premierLivreur->id,
                'date' => now(),
                'heure_depart' => '08:00:00',
                'statut' => 'PLANIFIEE',
            ]);

            $tournee->colis()->attach($premierColis->id);
        }
    }
}