<?php

use App\Enums\AttributionCausale;
use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Apprenant;
use App\Models\EvaluerM;
use App\Models\EvaluerN;
use App\Models\Graphique;
use App\Models\Matiere;
use App\Models\Metrique;
use App\Models\Notion;
use App\Models\Parcours;
use App\Models\Professeur;
use App\Models\ResponsableLegal;
use App\Models\Seance;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

test('la factory crée un enregistrement valide', function (string $modele) {
    $enregistrement = $modele::factory()->create();

    expect($enregistrement->exists)->toBeTrue();
})->with([
    Apprenant::class,
    Matiere::class,
    Notion::class,
    Parcours::class,
    Metrique::class,
    Seance::class,
    ResponsableLegal::class,
    Graphique::class,
    EvaluerN::class,
    EvaluerM::class,
]);

test('un professeur retrouve ses apprenants, parcours, matières, métriques et séances', function () {
    $professeur = Professeur::factory()->create();
    Apprenant::factory()->for($professeur)->create();
    Parcours::factory()->for($professeur)->create();
    Matiere::factory()->for($professeur)->create();
    Metrique::factory()->for($professeur)->create();
    Seance::factory()->for($professeur)->create();
    Apprenant::factory()->create();

    $professeur->loadCount(['apprenants', 'parcours', 'matieres', 'metriques', 'seances']);

    expect($professeur->apprenants_count)->toBe(1)
        ->and($professeur->parcours_count)->toBe(1)
        ->and($professeur->matieres_count)->toBe(1)
        ->and($professeur->metriques_count)->toBe(1)
        ->and($professeur->seances_count)->toBe(1);
});

test('une notion peut être découpée en sous-notions', function () {
    $notion = Notion::factory()->create();
    $sousNotion = Notion::factory()->for($notion->matiere)->create(['id_notion_parente' => $notion->id_notion]);

    expect($notion->sousNotions()->pluck('id_notion')->all())->toBe([$sousNotion->id_notion])
        ->and($sousNotion->notionParente->is($notion))->toBeTrue();
});

test('un parcours contient des matières', function () {
    $parcours = Parcours::factory()->create();
    $matiere = Matiere::factory()->for($parcours->professeur)->create();

    $parcours->matieres()->attach($matiere);

    expect($parcours->matieres()->sole()->is($matiere))->toBeTrue()
        ->and($matiere->parcours()->sole()->is($parcours))->toBeTrue();
});

test('l’inscription d’un apprenant à une matière garde sa date, son état et sa durée estimée', function () {
    $apprenant = Apprenant::factory()->create();
    $matiere = Matiere::factory()->for($apprenant->professeur)->create();

    $apprenant->matieres()->attach($matiere, ['date_debut' => '2026-09-05', 'etat' => 2, 'estimation_duree' => 9]);

    $inscription = $apprenant->matieres()->sole()->inscription;

    expect($inscription->date_debut->format('d/m/Y'))->toBe('05/09/2026')
        ->and($inscription->etat)->toBe(2)
        ->and($inscription->estimation_duree)->toBe(9);
});

test('les apprenants sont reliés à leurs séances et graphiques', function () {
    $apprenant = Apprenant::factory()->create();
    $seance = Seance::factory()->for($apprenant->professeur)->create();
    $graphique = Graphique::factory()->create();

    $seance->apprenants()->attach($apprenant);
    $graphique->apprenants()->attach($apprenant);

    $apprenant->loadCount(['seances', 'graphiques']);

    expect($apprenant->seances_count)->toBe(1)
        ->and($apprenant->graphiques_count)->toBe(1);
});

test('un apprenant peut avoir plusieurs responsables légaux', function () {
    $apprenant = Apprenant::factory()->create();
    $responsables = ResponsableLegal::factory()->count(2)->for($apprenant)->create();

    expect($apprenant->responsablesLegaux->modelKeys())->toBe($responsables->modelKeys());
});

test('sans mot de passe, un apprenant ou un responsable ne peut pas se connecter', function (string $modele) {
    $fournisseur = new EloquentUserProvider(app('hash'), $modele);
    $compte = $modele::factory()->create();

    expect($fournisseur->validateCredentials($compte, ['password' => '']))->toBeFalse()
        ->and($fournisseur->validateCredentials($compte, ['password' => 'secret']))->toBeFalse();

    $compte->update(['mdp' => 'secret']);

    expect($fournisseur->validateCredentials($compte, ['password' => 'secret']))->toBeTrue()
        ->and($compte->toArray())->not->toHaveKey('mdp');
})->with([Apprenant::class, ResponsableLegal::class]);

test('des frères et sœurs peuvent avoir chacun une fiche du même parent', function () {
    $parent = ['email' => 'marc.dupont@email.fr', 'telephone' => '06 98 76 54 32'];

    ResponsableLegal::factory()->count(2)->create($parent);

    expect(ResponsableLegal::where($parent)->count())->toBe(2);
});

test('supprimer un apprenant supprime ses responsables légaux', function () {
    $responsable = ResponsableLegal::factory()->create();

    $responsable->apprenant->delete();

    expect(ResponsableLegal::count())->toBe(0);
});

test('une métrique est rattachée à un seul pilier', function () {
    $metrique = Metrique::factory()->create(['pilier_cognitif' => Pilier::EspritCritique]);

    expect($metrique->refresh()->pilier_cognitif)->toBe(Pilier::EspritCritique)
        ->and(DB::table('metriques')->value('pilier_cognitif'))->toBe('Esprit critique');
});

test('une métrique peut servir à un calcul métacognitif, une seule fois par professeur', function () {
    $metrique = Metrique::factory()->indicateur(Indicateur::Confiance)->create();

    expect($metrique->refresh()->indicateur)->toBe(Indicateur::Confiance)
        ->and($metrique->pilier_cognitif)->toBe(Pilier::Metacognition)
        ->and(Metrique::factory()->create()->indicateur)->toBeNull()
        ->and(fn () => Metrique::factory()->for($metrique->professeur)->indicateur(Indicateur::Confiance)->create())
        ->toThrow(QueryException::class);
});

test('une confiance de 100 % est enregistrée', function () {
    $evaluation = EvaluerM::factory()->create(['max_note' => 100, 'note' => 100]);

    expect($evaluation->refresh()->note)->toBe('100.00');
});

test('un blocage sans réorientation est enregistré sans valeur', function () {
    $evaluation = EvaluerM::factory()->create(['note' => null]);

    expect($evaluation->refresh()->note)->toBeNull();
});

test('l’attribution causale est relevée sur la note d’une notion', function () {
    $evaluation = EvaluerN::factory()->create(['attribution_causale' => AttributionCausale::Effort]);

    expect($evaluation->refresh()->attribution_causale)->toBe(AttributionCausale::Effort)
        ->and(DB::table('evaluer_n')->value('attribution_causale'))->toBe('effort');
});

test('les paramètres d’un graphique sont relus comme un tableau', function () {
    $graphique = Graphique::factory()->create(['parametres_json' => ['fenetre' => 3]]);

    expect($graphique->refresh()->parametres_json)->toBe(['fenetre' => 3]);
});

test('une nouvelle saisie met à jour la note existante', function () {
    $evaluation = EvaluerN::factory()->create(['note' => 12]);
    $cle = $evaluation->only(['id_appr', 'id_seance', 'id_notion']);

    EvaluerN::updateOrCreate($cle, ['note' => 15.5]);

    expect(EvaluerN::where($cle)->count())->toBe(1)
        ->and(EvaluerN::where($cle)->value('note'))->toBe('15.50');
});

test('supprimer une note ne supprime que celle-ci', function () {
    $evaluation = EvaluerM::factory()->create();
    $autre = EvaluerM::factory()->create(['id_appr' => $evaluation->id_appr, 'id_seance' => $evaluation->id_seance]);

    $evaluation->delete();

    expect(EvaluerM::count())->toBe(1)
        ->and(EvaluerM::sole()->id_metrique)->toBe($autre->id_metrique);
});

test('le jeu de démonstration ne mélange pas les données de deux professeurs', function () {
    $this->seed(DatabaseSeeder::class);

    $inscriptionsCroisees = DB::table('inscrire')
        ->join('apprenants', 'apprenants.id_appr', '=', 'inscrire.id_appr')
        ->join('matieres', 'matieres.id_matiere', '=', 'inscrire.id_matiere')
        ->whereColumn('apprenants.id_prof', '!=', 'matieres.id_prof')
        ->count();
    $notesCroisees = DB::table('evaluer_n')
        ->join('apprenants', 'apprenants.id_appr', '=', 'evaluer_n.id_appr')
        ->join('seances', 'seances.id_seance', '=', 'evaluer_n.id_seance')
        ->whereColumn('apprenants.id_prof', '!=', 'seances.id_prof')
        ->count();

    $indicateursParProfesseur = DB::table('metriques')->whereNotNull('indicateur')
        ->groupBy('id_prof')->selectRaw('count(*) as total')->pluck('total')->unique()->all();

    expect(Professeur::where('email', 'test@example.com')->exists())->toBeTrue()
        ->and($indicateursParProfesseur)->toBe([count(Indicateur::cases())])
        ->and(DB::table('evaluer_n')->count())->toBeGreaterThan(0)
        ->and(DB::table('evaluer_m')->count())->toBeGreaterThan(0)
        ->and($inscriptionsCroisees)->toBe(0)
        ->and($notesCroisees)->toBe(0);
});
