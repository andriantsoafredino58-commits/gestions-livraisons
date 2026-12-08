<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        // Crée automatiquement un User avec le rôle client
        $user = User::factory()->create(['role' => 'client']);
        return [
            'user_id' => $user->id,
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'telephone' => $this->faker->phoneNumber(),
            'email' => $user->email,
            'adresse' => $this->faker->address(),
            'statut' => 'ACTIF',
        ];
    }
}