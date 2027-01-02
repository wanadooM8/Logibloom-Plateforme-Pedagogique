<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * Inscription d'un apprenant à une matière (table d'association avec ses propres colonnes).
 *
 * @property int $id_appr
 * @property int $id_matiere
 * @property Carbon $date_debut
 * @property int $etat 1 : en attente, 2 : en cours, 3 : terminé.
 * @property int $estimation_duree Durée estimée en mois.
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $ended_at
 */
class Inscrire extends Pivot
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inscrire';

    /**
     * Colonnes propres à l'inscription, à charger avec la relation.
     *
     * @var list<string>
     */
    public const COLONNES = ['date_debut', 'etat', 'estimation_duree', 'ended_at'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'etat' => 'integer',
            'estimation_duree' => 'integer',
            'ended_at' => 'datetime',
        ];
    }
}
