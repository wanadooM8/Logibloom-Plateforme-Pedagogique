<?php

namespace App\Models;

use Database\Factories\ApprenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id_appr
 * @property string $nom
 * @property string $prenom
 * @property Carbon $date_naiss
 * @property string $niveau
 * @property string|null $descriptif
 * @property bool $accord_donnees
 * @property string|null $enneagramme
 * @property string|null $disc
 * @property string|null $mdp
 * @property int $id_prof
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $ended_at
 */
#[Fillable(['nom', 'prenom', 'date_naiss', 'niveau', 'descriptif', 'accord_donnees', 'enneagramme', 'disc', 'mdp', 'id_prof', 'ended_at'])]
#[Hidden(['mdp'])]
class Apprenant extends Model
{
    /** @use HasFactory<ApprenantFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_appr';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_naiss' => 'date',
            'accord_donnees' => 'boolean',
            'mdp' => 'hashed',
            'ended_at' => 'datetime',
        ];
    }

    /**
     * Professeur qui suit l'apprenant.
     *
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'id_prof', 'id_prof');
    }

    /**
     * Matières suivies, avec les colonnes de l'inscription (`->inscription`).
     *
     * @return BelongsToMany<Matiere, $this, Inscrire, 'inscription'>
     */
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'inscrire', 'id_appr', 'id_matiere')
            ->using(Inscrire::class)
            ->as('inscription')
            ->withPivot(Inscrire::COLONNES)
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Seance, $this>
     */
    public function seances(): BelongsToMany
    {
        return $this->belongsToMany(Seance::class, 'participer', 'id_appr', 'id_seance')->withTimestamps();
    }

    /**
     * @return HasOne<ResponsableLegal, $this>
     */
    public function responsableLegal(): HasOne
    {
        return $this->hasOne(ResponsableLegal::class, 'id_appr', 'id_appr');
    }

    /**
     * @return BelongsToMany<Graphique, $this>
     */
    public function graphiques(): BelongsToMany
    {
        return $this->belongsToMany(Graphique::class, 'concerner', 'id_appr', 'id_graphique')->withTimestamps();
    }

    /**
     * @return HasMany<EvaluerN, $this>
     */
    public function evaluationsNotions(): HasMany
    {
        return $this->hasMany(EvaluerN::class, 'id_appr', 'id_appr');
    }

    /**
     * @return HasMany<EvaluerM, $this>
     */
    public function evaluationsMetriques(): HasMany
    {
        return $this->hasMany(EvaluerM::class, 'id_appr', 'id_appr');
    }

    public static function pourProfesseur(int $idProfesseur)
    {
        return static::query()->where('id_prof', $idProfesseur);
    }
}
