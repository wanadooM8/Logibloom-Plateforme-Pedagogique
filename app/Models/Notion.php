<?php

namespace App\Models;

use Database\Factories\NotionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id_notion
 * @property string $nom
 * @property string $description
 * @property float $coef_progression
 * @property string|null $commentaire
 * @property int $matiere_id
 * @property int|null $notion_id
 */
class Notion extends Model
{
    /** @use HasFactory<NotionFactory> */
    use HasFactory;

    protected $primaryKey = 'id_notion';

    protected $fillable = [
        'nom',
        'description',
        'coef_progression',
        'commentaire',
        'matiere_id',
        'notion_id',
    ];

    protected function casts(): array
    {
        return [
            'coef_progression' => 'float',
        ];
    }

    /**
     * @return BelongsTo<Matiere, $this>
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id', 'id_matiere');
    }

    /**
     * @return HasMany<Notion, $this>
     */
    public function sousNotions(): HasMany
    {
        return $this->hasMany(Notion::class, 'notion_id', 'id_notion');
    }

    /**
     * Indique si des sous-notions ou des évaluations dépendent de la notion.
     */
    public function estUtilisee(): bool
    {
        return $this->sousNotions()->exists()
            || DB::table('evaluer_n_s')->where('notion_id', $this->id_notion)->exists();
    }
}
