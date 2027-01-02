<?php

use App\Models\Apprenant;
use App\Models\Professeur;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Le schéma suit le dictionnaire de données (annexe 3 de la Conception), avec ces écarts décidés en équipe :
 * - `id_prof` sur `apprenants` et `seances`, pour isoler les données de chaque professeur ;
 * - un ou plusieurs responsables légaux par apprenant (`id_appr` dans `responsables_legaux`, plus de table `suivre`) ;
 * - pas d'`etat` sur `matieres` ni `notions` (la maîtrise dépend de l'apprenant) ;
 * - `metriques.indicateur` et `evaluer_n.attribution_causale` pour les données métacognitives.
 */
dataset('tables du dictionnaire', [
    'apprenants' => ['apprenants', ['id_appr', 'nom', 'prenom', 'date_naiss', 'niveau', 'descriptif', 'mdp', 'disc', 'enneagramme', 'accord_donnees', 'id_prof', 'created_at', 'updated_at', 'ended_at']],
    'responsables_legaux' => ['responsables_legaux', ['id_parent', 'nom', 'prenom', 'email', 'telephone', 'mdp', 'id_appr', 'created_at', 'updated_at']],
    'seances' => ['seances', ['id_seance', 'titre', 'date_debut', 'duree', 'id_prof', 'created_at', 'updated_at']],
    'parcours' => ['parcours', ['id_parcours', 'nom', 'niveau', 'description', 'id_prof', 'created_at', 'updated_at']],
    'matieres' => ['matieres', ['id_matiere', 'nom', 'description', 'id_prof', 'created_at', 'updated_at', 'ended_at']],
    'notions' => ['notions', ['id_notion', 'nom', 'description', 'coef_progression', 'commentaire', 'id_matiere', 'id_notion_parente', 'created_at', 'updated_at', 'ended_at']],
    'metriques' => ['metriques', ['id_metrique', 'pilier_cognitif', 'indicateur', 'nom', 'description', 'id_prof', 'created_at', 'updated_at']],
    'graphiques' => ['graphiques', ['id_graphique', 'parametres_json', 'type', 'created_at', 'updated_at', 'ended_at']],
    'contenir' => ['contenir', ['id_parcours', 'id_matiere', 'created_at', 'updated_at']],
    'inscrire' => ['inscrire', ['id_matiere', 'id_appr', 'date_debut', 'etat', 'estimation_duree', 'created_at', 'updated_at', 'ended_at']],
    'participer' => ['participer', ['id_seance', 'id_appr', 'created_at', 'updated_at']],
    'concerner' => ['concerner', ['id_graphique', 'id_appr', 'created_at', 'updated_at']],
    'evaluer_n' => ['evaluer_n', ['id_seance', 'id_appr', 'id_notion', 'max_note', 'note', 'coef', 'commentaire', 'attribution_causale', 'created_at', 'updated_at']],
    'evaluer_m' => ['evaluer_m', ['id_seance', 'id_appr', 'id_metrique', 'max_note', 'note', 'coef', 'commentaire', 'created_at', 'updated_at']],
]);

test('la table respecte le dictionnaire de données', function (string $table, array $colonnes) {
    expect(Schema::getColumnListing($table))->toEqualCanonicalizing($colonnes);
})->with('tables du dictionnaire');

/**
 * Crée une séance, une notion et un apprenant appartenant au même professeur.
 *
 * @return array{id_seance: int, id_notion: int, id_appr: int}
 */
function creerContexteEvaluation(): array
{
    $professeur = Professeur::factory()->create();
    $apprenant = Apprenant::factory()->for($professeur)->create();
    $maintenant = now();

    $idSeance = DB::table('seances')->insertGetId([
        'titre' => 'Exercices sur Pythagore',
        'date_debut' => $maintenant,
        'duree' => 60,
        'id_prof' => $professeur->id_prof,
        'created_at' => $maintenant,
    ]);
    $idMatiere = DB::table('matieres')->insertGetId([
        'nom' => 'Mathématiques',
        'id_prof' => $professeur->id_prof,
        'created_at' => $maintenant,
    ]);
    $idNotion = DB::table('notions')->insertGetId([
        'nom' => 'Théorème de Pythagore',
        'id_matiere' => $idMatiere,
        'created_at' => $maintenant,
    ]);

    return ['id_seance' => $idSeance, 'id_notion' => $idNotion, 'id_appr' => $apprenant->id_appr];
}

test('une seule note par apprenant, séance et notion', function () {
    $evaluation = creerContexteEvaluation();

    DB::table('evaluer_n')->insert([...$evaluation, 'note' => 12]);

    expect(fn () => DB::table('evaluer_n')->insert([...$evaluation, 'note' => 15]))
        ->toThrow(QueryException::class);
});

test('la note a un barème sur 20 et un coefficient de 1 par défaut', function () {
    $evaluation = creerContexteEvaluation();

    DB::table('evaluer_n')->insert([...$evaluation, 'note' => 14.5]);

    $note = DB::table('evaluer_n')->where($evaluation)->first();

    expect((float) $note->max_note)->toBe(20.0)
        ->and((int) $note->coef)->toBe(1);
});

test('supprimer un apprenant supprime ses évaluations et ses participations', function () {
    $evaluation = creerContexteEvaluation();
    DB::table('evaluer_n')->insert([...$evaluation, 'note' => 12]);
    DB::table('participer')->insert(['id_seance' => $evaluation['id_seance'], 'id_appr' => $evaluation['id_appr']]);

    Apprenant::query()->whereKey($evaluation['id_appr'])->delete();

    expect(DB::table('evaluer_n')->count())->toBe(0)
        ->and(DB::table('participer')->count())->toBe(0);
});
