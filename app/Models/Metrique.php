<?php

namespace App\Models;

use App\Enums\Indicateur;
use App\Enums\Pilier;
use Database\Factories\MetriqueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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

    /**
     * Nom ou description contenant le terme.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function recherche(Builder $query, string $terme): void
    {
        if ($terme === '') {
            return;
        }

        $query->where(fn (Builder $sousRequete) => $sousRequete
            ->whereLike('nom', "%{$terme}%")
            ->orWhereLike('description', "%{$terme}%"));
    }

    /**
     * Métriques d'un professeur triées par pilier puis par nom, avec leur nombre d'évaluations.
     *
     * @return Collection<int, Metrique>
     */
    public static function listePourProfesseur(Professeur $professeur, string $recherche = '', ?Pilier $pilier = null): Collection
    {
        return $professeur->metriques()
            ->getQuery()
            ->select(['id_metrique', 'nom', 'description', 'pilier_cognitif', 'indicateur'])
            ->recherche($recherche)
            ->when($pilier, fn (Builder $query) => $query->where('pilier_cognitif', $pilier))
            ->withCount('evaluations')
            ->orderBy('pilier_cognitif')
            ->orderBy('nom')
            ->get();
    }

    /**
     * Indicateurs déjà portés par une autre métrique du professeur (un indicateur par professeur).
     *
     * @return list<string>
     */
    public static function indicateursUtilises(Professeur $professeur, ?int $saufMetrique = null): array
    {
        return $professeur->metriques()
            ->whereNotNull('indicateur')
            ->when($saufMetrique, fn ($query) => $query->whereKeyNot($saufMetrique))
            ->pluck('indicateur')
            ->map(fn (Indicateur $indicateur) => $indicateur->value)
            ->values()
            ->all();
    }

    /**
     * Listes proposées dans le formulaire.
     *
     * @return array{piliers: list<string>, indicateurs: list<array{valeur: string, libelle: string}>, indicateursUtilises: list<string>}
     */
    public static function optionsFormulaire(Professeur $professeur, ?int $saufMetrique = null): array
    {
        return [
            'piliers' => array_map(fn (Pilier $pilier) => $pilier->value, Pilier::cases()),
            'indicateurs' => array_map(
                fn (Indicateur $indicateur) => ['valeur' => $indicateur->value, 'libelle' => $indicateur->libelle()],
                Indicateur::cases(),
            ),
            'indicateursUtilises' => self::indicateursUtilises($professeur, $saufMetrique),
        ];
    }
}
