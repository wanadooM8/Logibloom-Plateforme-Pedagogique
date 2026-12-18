<?php

namespace Database\Factories;

use App\Enums\AttributionCausale;
use App\Models\Apprenant;
use App\Models\EvaluerN;
use App\Models\Matiere;
use App\Models\Notion;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * La séance et l'élément évalué appartiennent au professeur de l'apprenant.
 *
 * @extends Factory<EvaluerN>
 */
class EvaluerNFactory extends Factory
{
    use CreatesEvaluation;

    protected $model = EvaluerN::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_appr' => Apprenant::factory(),
            'id_seance' => fn (array $attributs) => Seance::factory()->state(['id_prof' => $this->professeurDe($attributs)]),
            'id_notion' => fn (array $attributs) => Notion::factory()->state([
                'id_matiere' => Matiere::factory()->state(['id_prof' => $this->professeurDe($attributs)]),
            ]),
            ...$this->note(),
            'attribution_causale' => fake()->optional(0.3)->randomElement(AttributionCausale::cases()),
        ];
    }
}
