<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

class ZoneFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => $this->faker->unique()->city(),
            'description' => $this->faker->sentence(),
            'tarif_base' => 3000,
            'statut' => 'ACTIF',
        ];
    }
}