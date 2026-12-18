<?php

namespace Database\Factories;

use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Metrique;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Metrique>
 */
class MetriqueFactory extends Factory
{
    protected $model = Metrique::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Concentration soutenue', 'Rappel des définitions', 'Justification', 'Estimation de confiance', 'Repérage des erreurs']),
            'description' => fake()->optional()->text(150),
            'pilier_cognitif' => fake()->randomElement(Pilier::cases()),
            'indicateur' => null,
            'id_prof' => Professeur::factory(),
        ];
    }

    /**
     * Métrique de métacognition utilisée par un calcul (calibrage, TAS, TLB).
     */
    public function indicateur(Indicateur $indicateur): static
    {
        return $this->state(fn (array $attributes) => [
            'nom' => $indicateur->libelle(),
            'pilier_cognitif' => Pilier::Metacognition,
            'indicateur' => $indicateur,
        ]);
    }
}
