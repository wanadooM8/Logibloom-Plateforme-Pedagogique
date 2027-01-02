<?php

namespace App\Models;

use Database\Factories\MatiereFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id_matiere
 * @property string $nom
 * @property string|null $description
 * @property int $id_prof
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $ended_at
 */
#[Fillable(['nom', 'description', 'id_prof', 'ended_at'])]
class Matiere extends Model
{
    /** @use HasFactory<MatiereFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_matiere';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ended_at' => 'datetime',
        ];
    }

    /**
     * Professeur responsable de la matière.
     *
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<Notion, $this>
     */
    public function notions(): HasMany
    {
        return $this->hasMany(Notion::class, 'id_matiere', 'id_matiere');
    }

    /**
     * @return BelongsToMany<Parcours, $this>
     */
    public function parcours(): BelongsToMany
    {
        return $this->belongsToMany(Parcours::class, 'contenir', 'id_matiere', 'id_parcours')->withTimestamps();
    }

    /**
     * Apprenants inscrits, avec les colonnes de l'inscription (`->inscription`).
     *
     * @return BelongsToMany<Apprenant, $this, Inscrire, 'inscription'>
     */
    public function apprenants(): BelongsToMany
    {
        return $this->belongsToMany(Apprenant::class, 'inscrire', 'id_matiere', 'id_appr')
            ->using(Inscrire::class)
            ->as('inscription')
            ->withPivot(Inscrire::COLONNES)
            ->withTimestamps();
    }

    public static function pourProfesseur(int $idProfesseur)
    {
        return static::query()->where('id_prof', $idProfesseur);
    }
}
