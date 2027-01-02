<?php

namespace Database\Factories;

use App\Models\Graphique;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Graphique>
 */
class GraphiqueFactory extends Factory
{
    protected $model = Graphique::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parametres_json' => ['fenetre_moyenne_mobile' => 3],
            'type' => fake()->numberBetween(1, 4),
        ];
    }
}
