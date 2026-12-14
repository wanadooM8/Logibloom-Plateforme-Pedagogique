<?php

namespace Database\Factories;

use App\Models\Parcours;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parcours>
 */
class ParcoursFactory extends Factory
{
    protected $model = Parcours::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $niveau = fake()->randomElement(['6ème', '5ème', '4ème', '3ème']);

        return [
            'nom' => "Renforcement {$niveau}",
            'niveau' => $niveau,
            'description' => fake()->optional()->text(150),
            'id_prof' => Professeur::factory(),
        ];
    }
}
