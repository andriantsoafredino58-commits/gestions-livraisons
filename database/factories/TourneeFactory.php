<?php
namespace Database\Factories;
use App\Models\Livreur;
use Illuminate\Database\Eloquent\Factories\Factory;

class TourneeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference' => 'TRN-' . strtoupper($this->faker->bothify('???###')),
            'livreur_id' => Livreur::factory(),
            'date' => now(),
            'heure_depart' => '08:00:00',
            'statut' => 'PLANIFIEE',
        ];
    }
}