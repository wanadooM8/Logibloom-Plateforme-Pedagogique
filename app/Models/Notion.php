<?php

namespace App\Models;

use Database\Factories\NotionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Concept à maîtriser dans une matière ; peut être découpé en sous-notions.
 *
 * @property int $id_notion
 * @property string $nom
 * @property string|null $description
 * @property int $coef_progression
 * @property string|null $commentaire
 * @property int $id_matiere
 * @property int|null $id_notion_parente
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $ended_at
 */
#[Fillable(['nom', 'description', 'coef_progression', 'commentaire', 'id_matiere', 'id_notion_parente', 'ended_at'])]
class Notion extends Model
{
    /** @use HasFactory<NotionFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_notion';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'coef_progression' => 'integer',
            'ended_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Matiere, $this>
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'id_matiere', 'id_matiere');
    }

    /**
     * @return BelongsTo<Notion, $this>
     */
    public function notionParente(): BelongsTo
    {
        return $this->belongsTo(Notion::class, 'id_notion_parente', 'id_notion');
    }

    /**
     * @return HasMany<Notion, $this>
     */
    public function sousNotions(): HasMany
    {
        return $this->hasMany(Notion::class, 'id_notion_parente', 'id_notion');
    }


    /**
     * @return HasMany<EvaluerN, $this>
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(EvaluerN::class, 'id_notion', 'id_notion');
    }

    public static function pourProfesseur(int $idProfesseur)
    {
        return static::query()
            ->whereHas('matiere', fn ($matiere) => $matiere->where('id_prof', $idProfesseur));
    }
}
