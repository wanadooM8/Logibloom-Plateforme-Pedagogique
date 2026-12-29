<?php

use App\Models\Apprenant;
use App\Models\Matiere;
use App\Models\Notion;
use App\Models\Parcours;
use App\Models\Professeur;

function contexteParcours(): array
{
    $professeur = Professeur::factory()->create();
    $parcours = Parcours::factory()->create(['id_prof' => $professeur->id_prof]);
    $matiere = Matiere::factory()->create(['id_prof' => $professeur->id_prof]);
    $notion = Notion::factory()->create(['id_matiere' => $matiere->id_matiere]);
    $parcours->matieres()->attach($matiere);

    return [$professeur, $parcours, $matiere, $notion];
}

test('un professeur crée un parcours avec ses matières et notions', function () {
    $professeur = Professeur::factory()->create();
    $matiere = Matiere::factory()->create(['id_prof' => $professeur->id_prof]);
    $notion = Notion::factory()->create([
        'id_matiere' => $matiere->id_matiere,
        'coef_progression' => 2,
    ]);
    $autreProfesseur = Professeur::factory()->create();

    $this->actingAs($professeur, 'professeur')
        ->get(route('parcours.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('parcours/Create')
            ->has('matieresDisponibles', 1)
            ->has('niveaux'));

    $this->post(route('parcours.store'), [
        'nom' => 'Parcours de sixième',
        'niveau' => 'Sixième',
        'description' => 'Bases du collège.',
        'matiere_ids' => [$matiere->id_matiere],
        'notions' => [
            [
                'id_notion' => $notion->id_notion,
                'coef_progression' => 5,
            ],
        ],
        'id_prof' => $autreProfesseur->id_prof,
    ])->assertRedirect();

    $parcours = Parcours::sole();
    expect($parcours->id_prof)->toBe($professeur->id_prof)
        ->and($parcours->nom)->toBe('Parcours de sixième')
        ->and($parcours->matieres)->toHaveCount(1)
        ->and($notion->refresh()->coef_progression)->toBe(5);
});

test('un professeur consulte son parcours avec ses matières, notions et effectifs', function () {
    [$professeur, $parcours, $matiere] = contexteParcours();
    $autreMatiere = Matiere::factory()->create(['id_prof' => $professeur->id_prof]);
    $parcours->matieres()->attach($autreMatiere);

    $apprenantEnCours = Apprenant::factory()->create(['id_prof' => $professeur->id_prof]);
    $apprenantEnCours->matieres()->attach($matiere, [
        'date_debut' => '2026-12-01',
        'etat' => 2,
        'estimation_duree' => 6,
    ]);
    $apprenantEnCours->matieres()->attach($autreMatiere, [
        'date_debut' => '2026-12-01',
        'etat' => 1,
        'estimation_duree' => 6,
    ]);

    $apprenantAVenir = Apprenant::factory()->create(['id_prof' => $professeur->id_prof]);
    $apprenantAVenir->matieres()->attach($autreMatiere, [
        'date_debut' => '2026-12-01',
        'etat' => 1,
        'estimation_duree' => 6,
    ]);

    $apprenantTermine = Apprenant::factory()->create(['id_prof' => $professeur->id_prof]);
    $apprenantTermine->matieres()->attach($matiere, [
        'date_debut' => '2026-12-01',
        'etat' => 3,
        'estimation_duree' => 6,
    ]);

    $this->actingAs($professeur, 'professeur')
        ->get(route('parcours.show', $parcours))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('parcours/Show')
            ->where('parcours.id_parcours', $parcours->id_parcours)
            ->has('parcours.matieres', 2)
            ->has('parcours.matieres.0.notions', 1)
            ->where('effectifs.total', 3)
            ->where('effectifs.en_cours', 1)
            ->where('effectifs.a_venir', 2)
            ->where('effectifs.termines', 1));
});

test('un professeur met à jour son parcours, ses matières et les coefficients des notions', function () {
    [$professeur, $parcours, , $ancienneNotion] = contexteParcours();
    $ancienCoefficient = $ancienneNotion->coef_progression;
    $nouvelleMatiere = Matiere::factory()->create(['id_prof' => $professeur->id_prof]);
    $nouvelleNotion = Notion::factory()->create([
        'id_matiere' => $nouvelleMatiere->id_matiere,
        'coef_progression' => 1,
    ]);

    $this->actingAs($professeur, 'professeur')
        ->put(route('parcours.update', $parcours), [
            'nom' => 'Parcours modifié',
            'niveau' => 'Sixième',
            'description' => 'Description actualisée.',
            'matiere_ids' => [$nouvelleMatiere->id_matiere],
            'notions' => [
                [
                    'id_notion' => $nouvelleNotion->id_notion,
                    'coef_progression' => 4,
                ],
            ],
        ])
        ->assertRedirect(route('parcours.show', $parcours));

    $parcours->refresh();
    expect($parcours->nom)->toBe('Parcours modifié')
        ->and($parcours->niveau)->toBe('Sixième')
        ->and($parcours->description)->toBe('Description actualisée.')
        ->and($parcours->matieres()->pluck('matieres.id_matiere')->all())->toBe([$nouvelleMatiere->id_matiere])
        ->and($nouvelleNotion->refresh()->coef_progression)->toBe(4)
        ->and($ancienneNotion->refresh()->coef_progression)->toBe($ancienCoefficient);
});

test('un professeur ne peut pas consulter ou modifier le parcours d’un autre', function () {
    [, $parcours] = contexteParcours();
    $autreProfesseur = Professeur::factory()->create();

    $this->actingAs($autreProfesseur, 'professeur');

    $this->get(route('parcours.show', $parcours))->assertForbidden();
    $this->put(route('parcours.update', $parcours), [])->assertForbidden();
    $this->delete(route('parcours.destroy', $parcours))->assertForbidden();
});

test('un professeur ne peut pas ajouter la matière d’un autre au parcours', function () {
    [$professeur, $parcours] = contexteParcours();
    $autreProfesseur = Professeur::factory()->create();
    $matiereExterne = Matiere::factory()->create(['id_prof' => $autreProfesseur->id_prof]);

    $this->actingAs($professeur, 'professeur')
        ->put(route('parcours.update', $parcours), [
            'nom' => $parcours->nom,
            'niveau' => $parcours->niveau,
            'description' => $parcours->description,
            'matiere_ids' => [$matiereExterne->id_matiere],
            'notions' => [],
        ])
        ->assertSessionHasErrors('matiere_ids.0');

    expect($parcours->fresh()->matieres)->toHaveCount(1);
});
