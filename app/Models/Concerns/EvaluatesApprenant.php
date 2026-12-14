<?php

namespace App\Models\Concerns;

use App\Models\Apprenant;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Partie commune à EVALUERN et EVALUERM : la note d'un apprenant lors d'une séance.
 */
trait EvaluatesApprenant
{
    use HasCompositeKey;

    /**
     * Colonne utilisée par Eloquent quand une seule clé est attendue ;
     * la vraie clé est `compositeKey()`.
     */
    public function getKeyName(): string
    {
        return 'id_appr';
    }

    /**
     * Casts communs aux deux tables de notes.
     *
     * @return array<string, string>
     */
    protected function evaluationCasts(): array
    {
        return [
            'max_note' => 'decimal:2',
            'note' => 'decimal:2',
            'coef' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Apprenant, $this>
     */
    public function apprenant(): BelongsTo
    {
        return $this->belongsTo(Apprenant::class, 'id_appr', 'id_appr');
    }

    /**
     * @return BelongsTo<Seance, $this>
     */
    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class, 'id_seance', 'id_seance');
    }
}
