<?php
namespace Database\Factories;
use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;

class ColisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference' => 'COL-' . strtoupper($this->faker->bothify('???###')),
            'commande_id' => Commande::factory(),
            'description' => $this->faker->sentence(),
            'poids' => 2.5,
            'statut' => 'CREE',
        ];
    }
}