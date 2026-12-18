<?php

namespace Database\Factories;

use App\Models\Apprenant;
use App\Models\EvaluerM;
use App\Models\Metrique;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * La séance et l'élément évalué appartiennent au professeur de l'apprenant.
 *
 * @extends Factory<EvaluerM>
 */
class EvaluerMFactory extends Factory
{
    use CreatesEvaluation;

    protected $model = EvaluerM::class;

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
            'id_metrique' => fn (array $attributs) => Metrique::factory()->state(['id_prof' => $this->professeurDe($attributs)]),
            ...$this->note(),
        ];
    }
}
