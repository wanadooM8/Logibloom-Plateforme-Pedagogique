<?php

namespace App\Models;

use Database\Factories\SeanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Rendez-vous où le professeur note notions et métriques.
 *
 * @property int $id_seance
 * @property string $titre
 * @property Carbon $date_debut
 * @property int $duree Durée en minutes.
 * @property int $id_prof
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['titre', 'date_debut', 'duree', 'id_prof'])]
class Seance extends Model
{
    /** @use HasFactory<SeanceFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_seance';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
            'duree' => 'integer',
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
     * @return BelongsToMany<Apprenant, $this>
     */
    public function apprenants(): BelongsToMany
    {
        return $this->belongsToMany(Apprenant::class, 'participer', 'id_seance', 'id_appr')->withTimestamps();
    }

    /**
     * @return HasMany<EvaluerN, $this>
     */
    public function evaluationsNotions(): HasMany
    {
        return $this->hasMany(EvaluerN::class, 'id_seance', 'id_seance');
    }

    /**
     * @return HasMany<EvaluerM, $this>
     */
    public function evaluationsMetriques(): HasMany
    {
        return $this->hasMany(EvaluerM::class, 'id_seance', 'id_seance');
    }
}
