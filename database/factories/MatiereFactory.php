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
        $model = Matiere::class;

        return [
            'nom' => $this->faker->name(),
            'description' => $this->faker->text(),
            'etat' => $this->faker->word(),
            'created_at' => $this->faker->date(),
            'updated_at' => $this->faker->date(),
            'ended_at' => $this->faker->date(),
        ];
    }
}
