<?php

use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Apprenant;
use App\Models\EvaluerM;
use App\Models\Metrique;
use App\Models\Professeur;
use App\Models\Seance;
use App\Services\ScorePilierService;

test('le score du pilier est calculé en pourcentage pondéré et arrondi à une décimale', function () {
    $professeur = Professeur::factory()->create();
    $apprenant = Apprenant::factory()->create(['id_prof' => $professeur->id_prof]);
    $seances = Seance::factory()->count(2)->create(['id_prof' => $professeur->id_prof]);
    $metriques = Metrique::factory()->count(2)->create([
        'id_prof' => $professeur->id_prof,
        'pilier_cognitif' => Pilier::Memorisation,
    ]);

    EvaluerM::factory()->create([
        'id_appr' => $apprenant->id_appr,
        'id_seance' => $seances[0]->id_seance,
        'id_metrique' => $metriques[0]->id_metrique,
        'max_note' => 20,
        'note' => 12,
        'coef' => 1,
    ]);
    EvaluerM::factory()->create([
        'id_appr' => $apprenant->id_appr,
        'id_seance' => $seances[1]->id_seance,
        'id_metrique' => $metriques[1]->id_metrique,
        'max_note' => 20,
        'note' => 18.1,
        'coef' => 3,
    ]);

    $scores = app(ScorePilierService::class)->calculerPourApprenant($apprenant);

    expect($scores[Pilier::Memorisation->value])->toBe(82.9)
        ->and($scores[Pilier::Logique->value])->toBeNull();
});

test('les métriques indicatrices et les évaluations inexploitables sont ignorées', function () {
    $professeur = Professeur::factory()->create();
    $apprenant = Apprenant::factory()->create(['id_prof' => $professeur->id_prof]);
    $seances = Seance::factory()->count(5)->create(['id_prof' => $professeur->id_prof]);
    $metrique = Metrique::factory()->create([
        'id_prof' => $professeur->id_prof,
        'pilier_cognitif' => Pilier::Metacognition,
    ]);
    $confiance = Metrique::factory()->indicateur(Indicateur::Confiance)->create([
        'id_prof' => $professeur->id_prof,
    ]);

    foreach ([
        [$metrique, 20, 15, 1],
        [$confiance, 20, 20, 5],
        [$metrique, 20, null, 2],
        [$metrique, 0, 10, 2],
        [$metrique, 20, 10, 0],
    ] as $index => [$metriqueCourante, $maxNote, $note, $coef]) {
        EvaluerM::factory()->create([
            'id_appr' => $apprenant->id_appr,
            'id_seance' => $seances[$index]->id_seance,
            'id_metrique' => $metriqueCourante->id_metrique,
            'max_note' => $maxNote,
            'note' => $note,
            'coef' => $coef,
        ]);
    }

    $scores = app(ScorePilierService::class)->calculerPourApprenant($apprenant);

    expect($scores[Pilier::Metacognition->value])->toBe(75.0);
});

test('les scores restent isolés par apprenant et les cinq piliers non évalués valent null', function () {
    $professeur = Professeur::factory()->create();
    $apprenants = Apprenant::factory()->count(2)->create(['id_prof' => $professeur->id_prof]);
    $seance = Seance::factory()->create(['id_prof' => $professeur->id_prof]);
    $metrique = Metrique::factory()->create([
        'id_prof' => $professeur->id_prof,
        'pilier_cognitif' => Pilier::Logique,
    ]);

    EvaluerM::factory()->create([
        'id_appr' => $apprenants[1]->id_appr,
        'id_seance' => $seance->id_seance,
        'id_metrique' => $metrique->id_metrique,
        'max_note' => 20,
        'note' => 18,
    ]);

    $scores = app(ScorePilierService::class)->calculerPourApprenant($apprenants[0]);

    expect($scores)->toBe([
        Pilier::Memorisation->value => null,
        Pilier::Logique->value => null,
        Pilier::Comprehension->value => null,
        Pilier::Metacognition->value => null,
        Pilier::EspritCritique->value => null,
    ]);
});
