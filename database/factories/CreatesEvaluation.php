<?php

namespace Database\Factories;

use App\Models\Apprenant;

/**
 * Partie commune aux factories EvaluerN et EvaluerM.
 */
trait CreatesEvaluation
{
    /**
     * Professeur de l'apprenant évalué, pour créer la séance chez le même professeur.
     *
     * @param  array<string, mixed>  $attributs
     */
    protected function professeurDe(array $attributs): int
    {
        return (int) Apprenant::query()->whereKey($attributs['id_appr'])->value('id_prof');
    }

    /**
     * Note sur 20 par pas de 0,5.
     *
     * @return array{max_note: int, note: float, coef: int, commentaire: string|null}
     */
    protected function note(): array
    {
        return [
            'max_note' => 20,
            'note' => fake()->numberBetween(0, 40) / 2,
            'coef' => fake()->numberBetween(1, 3),
            'commentaire' => fake()->optional(0.3)->text(150),
        ];
    }
}
