<?php

namespace Database\Factories;

use App\Models\Apprenant;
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
            'nom' => fake()->words(2, true),
            'description' => fake()->text(200),
            'etat' => fake()->word(),
            'date_debut' => fake()->date(),
            'estimation_duree' => fake()->randomFloat(1, 1, 50),
            'id_prof' => Professeur::factory(),
            'id_appr' => Apprenant::factory(),
        ];
    }
}
