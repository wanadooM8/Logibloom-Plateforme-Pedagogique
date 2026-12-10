<?php

namespace Database\Factories;

use App\Models\Apprenant;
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
     * The current password being used by the factory.
     */
    protected static ?string $mdp;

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
            //'email' => fake()->unique()->safeEmail(),
            'date_naiss' => fake()->date(),
            'niveau' => fake()->word(),
            'descriptif' => fake()->paragraph(),
            'accord_donnees' => fake()->boolean(),
            'enneagramme' => fake()->optional()->word(),
            'disc' => fake()->optional()->word(),
            'mdp' => static::$mdp ?? fake()->password(),
        ];
    }
}
