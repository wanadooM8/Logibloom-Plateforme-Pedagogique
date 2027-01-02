<?php

namespace Database\Factories;

use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notion>
 */
class NotionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->words(2, true),
            'description' => fake()->text(150),
            'coef_progression' => fake()->numberBetween(1, 100),
            'commentaire' => fake()->optional()->text(150),
            'matiere_id' => Matiere::factory(),
        ];
    }
}
