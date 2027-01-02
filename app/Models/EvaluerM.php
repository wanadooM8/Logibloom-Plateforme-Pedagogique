<?php

namespace App\Models;

use App\Models\Concerns\EvaluatesApprenant;
use Database\Factories\EvaluerMFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Note de une métrique pour un apprenant lors d'une séance (une seule par triplet).
 *
 * @property int $id_appr
 * @property int $id_seance
 * @property int $id_metrique
 * @property string $max_note
 * @property string|null $note Vide pour un blocage sans réorientation.
 * @property int $coef
 * @property string|null $commentaire
 */
#[Fillable(['id_appr', 'id_seance', 'id_metrique', 'max_note', 'note', 'coef', 'commentaire'])]
class EvaluerM extends Model
{
    use EvaluatesApprenant;

    /** @use HasFactory<EvaluerMFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'evaluer_m';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ...$this->evaluationCasts(),
        ];
    }

    /**
     * @return list<string>
     */
    public function compositeKey(): array
    {
        return ['id_appr', 'id_seance', 'id_metrique'];
    }

    /**
     * @return BelongsTo<Metrique, $this>
     */
    public function metrique(): BelongsTo
    {
        return $this->belongsTo(Metrique::class, 'id_metrique', 'id_metrique');
    }
}
