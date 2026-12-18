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
    protected $model = Notion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Théorème de Pythagore', 'Fractions', 'Équations du premier degré', 'Accord du participe passé', 'Proportionnalité', 'Lecture de graphiques']),
            'description' => fake()->optional()->text(150),
            'coef_progression' => fake()->numberBetween(1, 10),
            'commentaire' => fake()->optional()->text(150),
            'id_matiere' => Matiere::factory(),
            'id_notion_parente' => null,
        ];
    }
}
