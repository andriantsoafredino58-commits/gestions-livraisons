<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivreurFactory extends Factory
{
    public function definition(): array
    {
        $user = User::factory()->create(['role' => 'livreur']);
        return [
            'user_id' => $user->id,
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'telephone' => $this->faker->phoneNumber(),
            'email' => $user->email,
            'type_vehicule' => 'MOTO',
            'numero_vehicule' => 'MOTO-' . $this->faker->numberBetween(100, 999),
            'statut' => 'ACTIF',
            'date_inscription' => now(),
        ];
    }
}