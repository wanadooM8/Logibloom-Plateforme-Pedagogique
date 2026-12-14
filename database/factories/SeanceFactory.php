<?php

namespace Database\Factories;

use App\Models\Professeur;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seance>
 */
class SeanceFactory extends Factory
{
    protected $model = Seance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->randomElement(['Exercices sur Pythagore', 'Révision des fractions', 'Méthodologie', 'Évaluation diagnostique']),
            'date_debut' => fake()->dateTimeBetween('-3 months', '+1 week'),
            'duree' => fake()->randomElement([30, 45, 60, 90]),
            'id_prof' => Professeur::factory(),
        ];
    }
}
