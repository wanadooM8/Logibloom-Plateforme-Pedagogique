<?php

namespace Database\Factories;

use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matiere>
 */
class MatiereFactory extends Factory
{
    protected $model = Matiere::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Mathématiques', 'Français', 'Histoire-Géographie', 'Anglais', 'Physique-Chimie', 'SVT']),
            'description' => fake()->optional()->text(150),
            'id_prof' => Professeur::factory(),
        ];
    }
}
