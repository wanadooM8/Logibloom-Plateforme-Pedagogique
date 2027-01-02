<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\SeanceFactory;
use DateTimeInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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
     * Dates envoyées au navigateur sans fuseau (« AAAA-MM-JJTHH:MM ») :
     * l'heure saisie par le professeur est l'heure affichée.
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d\TH:i');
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

    /**
     * Notions prévues pour la séance : une seule ligne par notion, quel que soit le nombre d'apprenants.
     * Le coefficient n'est pas repris ici (il peut différer d'un apprenant à l'autre et dupliquerait
     * la notion) : il se lit dans `evaluationsNotions`.
     *
     * @return BelongsToMany<Notion, $this>
     */
    public function notions(): BelongsToMany
    {
        return $this->belongsToMany(Notion::class, 'evaluer_n', 'id_seance', 'id_notion')->distinct();
    }

    /**
     * Fuseau dans lequel le professeur saisit les dates : `date_debut` est enregistrée sans fuseau.
     */
    public const FUSEAU = 'Europe/Paris';

    /** États d'une séance, dans l'ordre du cycle de vie. */
    public const ETATS = ['prevue', 'a_evaluer', 'terminee'];

    /** Nombre de séances par page dans la liste. */
    public const PAR_PAGE = 15;

    /**
     * Bilan incomplet : une notion sans note, ou aucune métrique saisie.
     * Même règle que l'attribut `etat`, en SQL pour filtrer et compter.
     */
    private const SQL_BILAN_INCOMPLET = '(exists (select 1 from evaluer_n where evaluer_n.id_seance = seances.id_seance and evaluer_n.note is null)'
        .' or not exists (select 1 from evaluer_m where evaluer_m.id_seance = seances.id_seance))';

    /**
     * Date et heure actuelles au format de `date_debut`, dans le fuseau du professeur.
     */
    public static function maintenant(): string
    {
        return now(self::FUSEAU)->format('Y-m-d H:i:s');
    }

    /**
     * Prévue tant que l'heure n'est pas passée, puis À évaluer jusqu'au bilan complet
     * (toutes les notions notées et au moins une métrique), puis Terminée.
     * Nécessite les compteurs de `avecAvancement()`.
     *
     * @return Attribute<string, never>
     */
    protected function etat(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->date_debut->format('Y-m-d H:i:s') > self::maintenant()) {
                return 'prevue';
            }

            return ($this->notes_manquantes_count ?? 1) > 0 || ($this->metriques_count ?? 0) === 0
                ? 'a_evaluer'
                : 'terminee';
        });
    }

    /**
     * Compteurs utilisés par l'attribut `etat` et la barre d'avancement.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function avecAvancement(Builder $query): void
    {
        $query->withCount([
            'evaluationsNotions as notes_attendues_count',
            'evaluationsNotions as notes_manquantes_count' => fn (Builder $evaluations) => $evaluations->whereNull('note'),
            'evaluationsMetriques as metriques_count',
        ]);
    }

    /**
     * Charge uniquement les colonnes affichées : apprenants, notions et leur matière.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function avecResume(Builder $query): void
    {
        $query->with([
            'apprenants' => fn ($apprenants) => $apprenants->select('apprenants.id_appr', 'apprenants.nom', 'apprenants.prenom', 'apprenants.niveau')->orderBy('apprenants.prenom'),
            'notions' => fn ($notions) => $notions->select('notions.id_notion', 'notions.nom', 'notions.id_matiere')->orderBy('notions.nom'),
            'notions.matiere:id_matiere,nom',
        ])->avecAvancement();
    }

    /**
     * Titre de la séance ou nom / prénom d'un de ses apprenants.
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
            ->whereLike('seances.titre', "%{$terme}%")
            ->orWhereHas('apprenants', fn (Builder $apprenants) => $apprenants
                ->whereLike('apprenants.nom', "%{$terme}%")
                ->orWhereLike('apprenants.prenom', "%{$terme}%")));
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function dansEtat(Builder $query, ?string $etat): void
    {
        $maintenant = self::maintenant();

        match ($etat) {
            'prevue' => $query->where('seances.date_debut', '>', $maintenant),
            'a_evaluer' => $query->where('seances.date_debut', '<=', $maintenant)->whereRaw(self::SQL_BILAN_INCOMPLET),
            'terminee' => $query->where('seances.date_debut', '<=', $maintenant)->whereRaw('not '.self::SQL_BILAN_INCOMPLET),
            default => null,
        };
    }

    /**
     * Nombre de séances par état, en une seule requête.
     *
     * @return array{toutes: int, prevue: int, a_evaluer: int, terminee: int}
     */
    public static function compteursParEtat(Professeur $professeur, string $recherche = ''): array
    {
        $maintenant = self::maintenant();

        $ligne = $professeur->seances()
            ->recherche($recherche)
            ->toBase()
            ->selectRaw('count(*) as toutes')
            ->selectRaw('sum(case when seances.date_debut > ? then 1 else 0 end) as prevue', [$maintenant])
            ->selectRaw('sum(case when seances.date_debut <= ? and '.self::SQL_BILAN_INCOMPLET.' then 1 else 0 end) as a_evaluer', [$maintenant])
            ->first();

        $toutes = (int) $ligne->toutes;
        $prevue = (int) $ligne->prevue;
        $aEvaluer = (int) $ligne->a_evaluer;

        return [
            'toutes' => $toutes,
            'prevue' => $prevue,
            'a_evaluer' => $aEvaluer,
            'terminee' => $toutes - $prevue - $aEvaluer,
        ];
    }

    /**
     * @return Builder<Seance>
     */
    private static function requeteListe(Professeur $professeur, string $recherche, ?string $etat): Builder
    {
        return $professeur->seances()
            ->getQuery()
            ->select(['seances.id_seance', 'seances.titre', 'seances.date_debut', 'seances.duree'])
            ->recherche($recherche)
            ->dansEtat($etat)
            ->avecResume();
    }

    /**
     * Vue liste paginée : les séances prévues de la plus proche à la plus lointaine,
     * les autres de la plus récente à la plus ancienne.
     *
     * @return LengthAwarePaginator<int, Seance>
     */
    public static function pagePourProfesseur(Professeur $professeur, string $recherche = '', ?string $etat = null): LengthAwarePaginator
    {
        $page = self::requeteListe($professeur, $recherche, $etat)
            ->orderBy('seances.date_debut', $etat === 'prevue' ? 'asc' : 'desc')
            ->paginate(self::PAR_PAGE)
            ->withQueryString();

        $page->getCollection()->each->append('etat');

        return $page;
    }

    /**
     * Vue semaine : séances du lundi au dimanche inclus.
     *
     * @return Collection<int, Seance>
     */
    public static function semainePourProfesseur(Professeur $professeur, CarbonInterface $lundi, string $recherche = '', ?string $etat = null): Collection
    {
        return self::requeteListe($professeur, $recherche, $etat)
            ->whereBetween('seances.date_debut', [
                $lundi->copy()->startOfDay()->format('Y-m-d H:i:s'),
                $lundi->copy()->addDays(6)->endOfDay()->format('Y-m-d H:i:s'),
            ])
            ->orderBy('seances.date_debut')
            ->get()
            ->each->append('etat');
    }

    /**
     * Listes proposées dans le formulaire de planification (éléments non archivés du professeur).
     *
     * @return array{apprenants: Collection<int, Apprenant>, matieres: Collection<int, Matiere>, parcours: Collection<int, Parcours>, notions: Collection<int, Notion>}
     */
    public static function optionsFormulaire(Professeur $professeur): array
    {
        return [
            'apprenants' => $professeur->apprenants()
                ->whereNull('ended_at')
                ->orderBy('prenom')
                ->orderBy('nom')
                ->get(['id_appr', 'nom', 'prenom', 'niveau']),
            'matieres' => $professeur->matieres()
                ->whereNull('ended_at')
                ->with(['parcours' => fn ($parcours) => $parcours->select('parcours.id_parcours')])
                ->orderBy('nom')
                ->get(['id_matiere', 'nom']),
            'parcours' => $professeur->parcours()
                ->orderBy('nom')
                ->get(['id_parcours', 'nom', 'niveau']),
            'notions' => Notion::pourProfesseur($professeur->id_prof)
                ->whereNull('ended_at')
                ->orderBy('nom')
                ->get(['id_notion', 'nom', 'id_matiere']),
        ];
    }

    /**
     * Enregistre la séance, ses apprenants et ses notions en une seule transaction.
     * Les notes déjà saisies sont conservées pour les couples apprenant / notion qui restent.
     *
     * @param  array{titre: string, date_debut: string, duree: int}  $attributs
     * @param  list<int>  $apprenantIds
     * @param  array<int, int>  $coefficientParNotion  id_notion => coefficient
     */
    public function enregistrer(array $attributs, array $apprenantIds, array $coefficientParNotion): void
    {
        DB::transaction(function () use ($attributs, $apprenantIds, $coefficientParNotion) {
            $this->fill($attributs)->save();
            $this->apprenants()->sync($apprenantIds);

            $notionIds = array_keys($coefficientParNotion);

            $this->evaluationsNotions()
                ->where(fn (Builder $query) => $query->whereNotIn('id_appr', $apprenantIds)->orWhereNotIn('id_notion', $notionIds))
                ->delete();
            $this->evaluationsMetriques()->whereNotIn('id_appr', $apprenantIds)->delete();

            $lignes = [];
            foreach ($apprenantIds as $idApprenant) {
                foreach ($coefficientParNotion as $idNotion => $coefficient) {
                    $lignes[] = [
                        'id_appr' => $idApprenant,
                        'id_seance' => $this->id_seance,
                        'id_notion' => $idNotion,
                        'max_note' => 20,
                        'note' => null,
                        'coef' => $coefficient,
                    ];
                }
            }

            // Une seule requête : insère les nouveaux couples, ne met à jour que le coefficient des autres.
            EvaluerN::upsert($lignes, ['id_appr', 'id_seance', 'id_notion'], ['coef']);
        });
    }

    /**
     * Tout ce qu'affiche la fiche d'une séance, y compris les notes et métriques du bilan.
     */
    public function chargerPourConsultation(): static
    {
        $this->load([
            'apprenants' => fn ($apprenants) => $apprenants->select('apprenants.id_appr', 'apprenants.nom', 'apprenants.prenom', 'apprenants.niveau')->orderBy('apprenants.prenom'),
            'notions' => fn ($notions) => $notions->select('notions.id_notion', 'notions.nom', 'notions.id_matiere')->orderBy('notions.nom'),
            'notions.matiere:id_matiere,nom',
            'notions.matiere.parcours' => fn ($parcours) => $parcours->select('parcours.id_parcours', 'parcours.nom', 'parcours.niveau'),
            'evaluationsNotions:id_appr,id_seance,id_notion,note,max_note,coef',
            'evaluationsMetriques:id_appr,id_seance,id_metrique,note,max_note',
            'evaluationsMetriques.metrique:id_metrique,nom,pilier_cognitif',
        ])->loadCount([
            'evaluationsNotions as notes_attendues_count',
            'evaluationsNotions as notes_manquantes_count' => fn (Builder $evaluations) => $evaluations->whereNull('note'),
            'evaluationsMetriques as metriques_count',
        ]);

        return $this->append('etat');
    }

    public function chargerPourEdition(): static
    {
        return $this->load([
            'apprenants' => fn ($apprenants) => $apprenants->select('apprenants.id_appr'),
            'notions' => fn ($notions) => $notions->select('notions.id_notion', 'notions.id_matiere'),
            'evaluationsNotions:id_appr,id_seance,id_notion,coef',
        ]);
    }
}
