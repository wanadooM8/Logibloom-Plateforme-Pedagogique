<?php

namespace Database\Factories;

use App\Models\Apprenant;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Apprenant>
 */
class ApprenantFactory extends Factory
{
    /**
     * The model the factory corresponds to.
     *
     * @var class-string<Apprenant>
     */
    protected $model = Apprenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'date_naiss' => fake()->dateTimeBetween('-17 years', '-10 years')->format('Y-m-d'),
            'niveau' => fake()->randomElement(['6ème', '5ème', '4ème', '3ème', '2nde', '1ère', 'Terminale']),
            'descriptif' => fake()->optional()->text(150),
            'accord_donnees' => fake()->boolean(),
            'enneagramme' => fake()->optional()->randomElement(array_map(fn (int $type): string => "Type {$type}", range(1, 9))),
            'disc' => fake()->optional()->randomElement(['Dominant', 'Influent', 'Stable', 'Consciencieux']),
            'mdp' => null,
            'id_prof' => Professeur::factory(),
        ];
    }
}
