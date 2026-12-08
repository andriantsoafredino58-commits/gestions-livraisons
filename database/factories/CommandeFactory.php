<?php
namespace Database\Factories;
use App\Models\Client;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference' => 'CMD-' . strtoupper($this->faker->bothify('???###')),
            'client_id' => Client::factory(),
            'zone_id' => Zone::factory(),
            'date' => now(),
            'adresse_depart' => $this->faker->address(),
            'adresse_destination' => $this->faker->address(),
            'type_livraison' => 'STANDARD',
            'priorite' => 'NORMALE',
            'montant' => 5000,
            'statut' => 'EN_ATTENTE',
        ];
    }
}