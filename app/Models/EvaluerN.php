<?php

namespace App\Models;

use App\Enums\AttributionCausale;
use App\Models\Concerns\EvaluatesApprenant;
use Database\Factories\EvaluerNFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Note d’une notion pour un apprenant lors d'une séance (une seule par triplet).
 *
 * @property int $id_appr
 * @property int $id_seance
 * @property int $id_notion
 * @property string $max_note
 * @property string|null $note Vide tant que la séance n’est pas évaluée.
 * @property int $coef
 * @property string|null $commentaire
 * @property AttributionCausale|null $attribution_causale
 */
#[Fillable(['id_appr', 'id_seance', 'id_notion', 'max_note', 'note', 'coef', 'commentaire', 'attribution_causale'])]
class EvaluerN extends Model
{
    use EvaluatesApprenant;

    /** @use HasFactory<EvaluerNFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'evaluer_n';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ...$this->evaluationCasts(),
            'attribution_causale' => AttributionCausale::class,
        ];
    }

    /**
     * @return list<string>
     */
    public function compositeKey(): array
    {
        return ['id_appr', 'id_seance', 'id_notion'];
    }

    /**
     * @return BelongsTo<Notion, $this>
     */
    public function notion(): BelongsTo
    {
        return $this->belongsTo(Notion::class, 'id_notion', 'id_notion');
    }
}
