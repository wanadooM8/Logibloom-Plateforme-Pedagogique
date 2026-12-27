<?php

use App\Models\Apprenant;
use App\Models\EvaluerM;
use App\Models\EvaluerN;
use App\Models\Matiere;
use App\Models\Metrique;
use App\Models\Notion;
use App\Models\Professeur;
use App\Models\Seance;

function contexteSeance(): array
{
    $professeur = Professeur::factory()->create();
    $apprenants = Apprenant::factory()->count(2)->create(['id_prof' => $professeur->id_prof]);
    $matiere = Matiere::factory()->create(['id_prof' => $professeur->id_prof]);
    $notions = Notion::factory()->count(2)->create(['id_matiere' => $matiere->id_matiere]);

    return [$professeur, $apprenants, $matiere, $notions];
}

function donneesSeance(array $contexte, array $surcharge = []): array
{
    [, $apprenants, $matiere, $notions] = $contexte;

    return [
        'titre' => 'Révision des fractions',
        'date_debut' => now(Seance::FUSEAU)->addDays(7)->format('Y-m-d\TH:i'),
        'duree' => 60,
        'apprenant_ids' => $apprenants->pluck('id_appr')->all(),
        'matiere_id' => $matiere->id_matiere,
        'notion_ids' => $notions->pluck('id_notion')->all(),
        'coefficient_notions' => [$notions[0]->id_notion => 3, $notions[1]->id_notion => 1],
        ...$surcharge,
    ];
}

test('un invité est redirigé vers la connexion', function () {
    $this->get(route('seances.index'))->assertRedirect(route('login'));
});

test('le professeur crée une séance avec ses apprenants et notions', function () {
    $contexte = contexteSeance();
    [$professeur, , , $notions] = $contexte;
    $donnees = donneesSeance($contexte);

    $this->actingAs($professeur, 'professeur')
        ->post(route('seances.store'), $donnees)
        ->assertRedirect();

    $seance = Seance::sole();
    expect($seance->apprenants)->toHaveCount(2)
        ->and($seance->evaluationsNotions)->toHaveCount(4)
        ->and(EvaluerN::where('id_notion', $notions[0]->id_notion)->pluck('coef')->unique()->all())->toBe([3])
        ->and($seance->toArray()['date_debut'])->toBe($donnees['date_debut']);
});

test('la liste et la consultation affichent la bonne séance', function () {
    $contexte = contexteSeance();
    [$professeur] = $contexte;
    $this->actingAs($professeur, 'professeur')->post(route('seances.store'), donneesSeance($contexte));
    $seance = Seance::sole();

    $this->get(route('seances.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('seances/Index')
            ->where('filters.vue', 'liste')
            ->has('seances.data', 1)
            ->has('seances.data.0.notions', 2)
            ->where('seances.data.0.etat', 'prevue'));

    $semaine = now(Seance::FUSEAU)->addDays(7)->startOfWeek()->toDateString();
    $this->get(route('seances.index', ['vue' => 'semaine', 'semaine' => $semaine]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('filters.vue', 'semaine')
            ->where('filters.semaine', $semaine)
            ->where('seances', null)
            ->has('semaine', 1));

    $this->get(route('seances.show', $seance))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('seances/Show')
            ->where('seance.id_seance', $seance->id_seance)
            ->where('seance.etat', 'prevue')
            ->has('seance.apprenants', 2)
            ->has('seance.notions', 2));
});

test('les séances sont filtrées et comptées par état', function () {
    $contexte = contexteSeance();
    [$professeur, $apprenants] = $contexte;
    $this->actingAs($professeur, 'professeur');

    // Prévue, à évaluer, terminée (toutes les notes + une métrique).
    $this->post(route('seances.store'), donneesSeance($contexte, ['titre' => 'Prévue', 'date_debut' => now(Seance::FUSEAU)->addDay()->format('Y-m-d\TH:i')]));
    $this->post(route('seances.store'), donneesSeance($contexte, ['titre' => 'Passée', 'date_debut' => now(Seance::FUSEAU)->subDay()->format('Y-m-d\TH:i')]));
    $this->post(route('seances.store'), donneesSeance($contexte, ['titre' => 'Bilan fait', 'date_debut' => now(Seance::FUSEAU)->subDays(2)->format('Y-m-d\TH:i')]));

    $terminee = Seance::where('titre', 'Bilan fait')->sole();
    EvaluerN::where('id_seance', $terminee->id_seance)->update(['note' => 12]);
    $metrique = Metrique::factory()->create(['id_prof' => $professeur->id_prof]);
    EvaluerM::create(['id_appr' => $apprenants[0]->id_appr, 'id_seance' => $terminee->id_seance, 'id_metrique' => $metrique->id_metrique, 'max_note' => 8, 'note' => 6, 'coef' => 1]);

    $this->get(route('seances.index'))
        ->assertInertia(fn ($page) => $page
            ->where('compteurs', ['toutes' => 3, 'prevue' => 1, 'a_evaluer' => 1, 'terminee' => 1]));

    foreach (['prevue' => 'Prévue', 'a_evaluer' => 'Passée', 'terminee' => 'Bilan fait'] as $etat => $titre) {
        $this->get(route('seances.index', ['etat' => $etat]))
            ->assertInertia(fn ($page) => $page
                ->where('filters.etat', $etat)
                ->has('seances.data', 1)
                ->where('seances.data.0.titre', $titre)
                ->where('seances.data.0.etat', $etat));
    }

    $this->get(route('seances.index', ['search' => $apprenants[1]->prenom]))
        ->assertInertia(fn ($page) => $page->has('seances.data', 3));
});

test('la modification conserve les notes déjà saisies', function () {
    $contexte = contexteSeance();
    [$professeur, $apprenants, , $notions] = $contexte;
    $this->actingAs($professeur, 'professeur')->post(route('seances.store'), donneesSeance($contexte));
    $seance = Seance::sole();

    EvaluerN::where('id_seance', $seance->id_seance)
        ->where('id_appr', $apprenants[0]->id_appr)
        ->where('id_notion', $notions[0]->id_notion)
        ->update(['note' => 15]);

    $this->get(route('seances.edit', $seance))->assertOk();

    $this->put(route('seances.update', $seance), donneesSeance($contexte, [
        'titre' => 'Fractions (suite)',
        'apprenant_ids' => [$apprenants[0]->id_appr],
        'coefficient_notions' => [$notions[0]->id_notion => 5, $notions[1]->id_notion => 2],
    ]))->assertRedirect(route('seances.show', $seance));

    $seance->refresh();
    expect($seance->titre)->toBe('Fractions (suite)')
        ->and($seance->apprenants)->toHaveCount(1)
        ->and($seance->evaluationsNotions)->toHaveCount(2)
        ->and((float) EvaluerN::where('id_notion', $notions[0]->id_notion)->value('note'))->toBe(15.0)
        ->and(EvaluerN::where('id_notion', $notions[0]->id_notion)->value('coef'))->toBe(5);
});

test('un professeur ne peut ni voir ni modifier la séance d’un autre', function () {
    $contexte = contexteSeance();
    [$professeur] = $contexte;
    $this->actingAs($professeur, 'professeur')->post(route('seances.store'), donneesSeance($contexte));
    $seance = Seance::sole();

    $autre = Professeur::factory()->create();
    $this->actingAs($autre, 'professeur');

    $this->get(route('seances.show', $seance))->assertForbidden();
    $this->get(route('seances.edit', $seance))->assertForbidden();
    $this->delete(route('seances.destroy', $seance))->assertForbidden();
    $this->post(route('seances.store'), donneesSeance($contexte))->assertSessionHasErrors(['apprenant_ids.0', 'matiere_id']);
});

test('la suppression retire la séance et ses évaluations', function () {
    $contexte = contexteSeance();
    [$professeur] = $contexte;
    $this->actingAs($professeur, 'professeur')->post(route('seances.store'), donneesSeance($contexte));
    $seance = Seance::sole();

    $this->delete(route('seances.destroy', $seance))->assertRedirect(route('seances.index'));

    expect(Seance::count())->toBe(0)->and(EvaluerN::count())->toBe(0);
});

test('une notion n’apparaît qu’une fois même si son coefficient diffère selon l’apprenant', function () {
    $contexte = contexteSeance();
    [$professeur, $apprenants, , $notions] = $contexte;
    $this->actingAs($professeur, 'professeur')->post(route('seances.store'), donneesSeance($contexte));
    $seance = Seance::sole();

    // Cas des données de démonstration : coefficients tirés au hasard pour chaque apprenant.
    EvaluerN::where('id_seance', $seance->id_seance)
        ->where('id_appr', $apprenants[1]->id_appr)
        ->where('id_notion', $notions[0]->id_notion)
        ->update(['coef' => 1]);

    $this->get(route('seances.index'))
        ->assertInertia(fn ($page) => $page->has('seances.data.0.notions', 2));

    $this->get(route('seances.show', $seance))
        ->assertInertia(fn ($page) => $page->has('seance.notions', 2));

    $this->get(route('seances.edit', $seance))
        ->assertInertia(fn ($page) => $page->has('seance.notions', 2)
            ->has('seance.evaluations_notions', 4));
});
