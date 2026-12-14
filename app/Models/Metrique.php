<?php

namespace App\Models;

use App\Enums\Indicateur;
use App\Enums\Pilier;
use Database\Factories\MetriqueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Critère mesurant un aspect cognitif, rattaché à un seul pilier.
 * Si `indicateur` est rempli, la métrique sert à un calcul (calibrage, TAS, TLB) et ne compte pas dans le pilier.
 *
 * @property int $id_metrique
 * @property string $nom
 * @property string|null $description
 * @property Pilier $pilier_cognitif
 * @property Indicateur|null $indicateur
 * @property int $id_prof
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nom', 'description', 'pilier_cognitif', 'indicateur', 'id_prof'])]
class Metrique extends Model
{
    /** @use HasFactory<MetriqueFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_metrique';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pilier_cognitif' => Pilier::class,
            'indicateur' => Indicateur::class,
        ];
    }

    /**
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<EvaluerM, $this>
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(EvaluerM::class, 'id_metrique', 'id_metrique');
    }
}
