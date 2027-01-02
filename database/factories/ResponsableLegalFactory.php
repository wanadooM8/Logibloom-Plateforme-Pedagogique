<?php

namespace Database\Factories;

use App\Models\Apprenant;
use App\Models\ResponsableLegal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResponsableLegal>
 */
class ResponsableLegalFactory extends Factory
{
    protected $model = ResponsableLegal::class;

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
            'email' => fake()->safeEmail(),
            'telephone' => fake()->numerify('06 ## ## ## ##'),
            'mdp' => null,
            'id_appr' => Apprenant::factory(),
        ];
    }
}
