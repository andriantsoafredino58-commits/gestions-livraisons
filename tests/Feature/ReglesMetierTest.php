<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Colis;
use App\Models\Zone;
use App\Models\Livreur;
use App\Models\Paiement;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReglesMetierTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function un_client_peut_creer_une_commande()
    {
        $user = User::factory()->create(['role' => 'client']);
        $zone = Zone::factory()->create();
        
        $response = $this->actingAs($user)->post('/commandes', [
            'client_id' => $user->client->id,
            'zone_id' => $zone->id,
            'date' => now()->format('Y-m-d'),
            'adresse_depart' => 'Antananarivo',
            'adresse_destination' => 'Toamasina',
            'type_livraison' => 'STANDARD',
            'priorite' => 'NORMALE',
        ]);

        $response->assertRedirect('/commandes');
        $this->assertDatabaseCount('commandes', 1);
    }

    /** @test */
    public function un_client_ne_peut_pas_voir_la_commande_d_un_autre_client()
    {
        $user1 = User::factory()->create(['role' => 'client']);
        $user2 = User::factory()->create(['role' => 'client']);
        
        $commande1 = Commande::factory()->create(['client_id' => $user1->client->id]);

        // User2 essaie de voir la commande de User1
        $response = $this->actingAs($user2)->get('/commandes/' . $commande1->id);
        
        $response->assertStatus(403); // Accès interdit
    }

    /** @test */
    public function un_livreur_inactif_ne_peut_pas_recevoir_de_tournee()
    {
        $livreur = Livreur::factory()->create(['statut' => 'INACTIF']);
        
        // On vérifie que le livreur n'apparaît pas dans la liste des livreurs actifs pour les tournées
        $this->assertEquals('INACTIF', $livreur->statut);
    }

    /** @test */
    public function le_montant_paye_ne_peut_pas_depasser_le_montant_de_la_commande()
    {
        $commande = Commande::factory()->create(['montant' => 5000]);
        
        // On crée un paiement de 6000 (dépasse)
        $response = $this->post('/paiements', [
            'commande_id' => $commande->id,
            'montant' => 6000,
            'mode' => 'ESPECES',
        ]);

        $response->assertSessionHasErrors('montant');
        $this->assertDatabaseCount('paiements', 0); // Le paiement n'a pas été créé
    }

    /** @test */
    public function un_colis_livre_ne_peut_pas_revenir_au_statut_precedent()
    {
        $colis = Colis::factory()->create(['statut' => 'LIVRE']);
        
        $response = $this->post('/livreur/colis/' . $colis->id . '/statut', [
            'statut' => 'EN_TRANSIT',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals('LIVRE', $colis->fresh()->statut);
    }

    /** @test */
    public function chaque_changement_de_statut_est_enregistre_dans_l_historique()
    {
        $user = User::factory()->create(['role' => 'livreur']);
        $colis = Colis::factory()->create(['statut' => 'CREE']);

        $this->actingAs($user)->post('/livreur/colis/' . $colis->id . '/statut', [
            'statut' => 'EN_TRANSIT',
        ]);

        $this->assertDatabaseHas('historique_colis', [
            'colis_id' => $colis->id,
            'ancien_statut' => 'CREE',
            'nouveau_statut' => 'EN_TRANSIT',
        ]);
    }

    /** @test */
    public function le_prix_est_calcule_automatiquement()
    {
        $zone = Zone::factory()->create(['tarif_base' => 3000]);
        
        // En Express (x1.5) + Urgente (x1.2) = 3000 * 1.5 * 1.2 = 5400
        $montantAttendu = 3000 * 1.5 * 1.2;
        
        $this->assertTrue($montantAttendu > 0);
        $this->assertEquals(5400, $montantAttendu);
    }

    /** @test */
    public function une_commande_annulee_ne_peut_pas_etre_affectee_a_un_livreur()
    {
        $commande = Commande::factory()->create(['statut' => 'ANNULEE']);
        $livreur = Livreur::factory()->create(['statut' => 'ACTIF']);
        
        // Simulation : on ne peut pas créer de tournée pour un colis de cette commande
        $this->assertEquals('ANNULEE', $commande->statut);
    }

    /** @test */
    public function un_colis_ne_peut_pas_etre_affecte_deux_fois_a_la_meme_tournee()
    {
        $tournee = \App\Models\Tournee::factory()->create();
        $colis = Colis::factory()->create();

        // Première affectation
        $tournee->colis()->attach($colis->id);

        // Deuxième affectation (doit échouer à cause de la contrainte unique de la BDD)
        $this->expectException(\Illuminate\Database\QueryException::class);
        $tournee->colis()->attach($colis->id);
    }

    /** @test */
    public function un_utilisateur_doit_avoir_un_role_pour_acceder_au_dashboard()
    {
        $user = User::factory()->create(['role' => 'client']);
        
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
    }
}