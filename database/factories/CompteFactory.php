<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use PhpParser\Node\Stmt\Block;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class CompteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
            'id'=>fake()->uuid(),
            "type"=>fake()->randomElement(['cheque','epargne']),
            "statut"=>fake()->randomElement(['actif','inactif',"Bloque"]),
            "devise"=>fake()->randomElement(['FCA','$','EURO']),
            "solde"=>fake()->randomFloat(2, 0, 1000000),
            'client_id'=>fake()->Client::factory(),
            'numcompte' => $this->faker->unique()->numerify('##########'),




            


        ];
    }
}
