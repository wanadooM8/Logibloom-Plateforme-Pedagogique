<?php

use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Metrique;
use App\Models\Professeur;

test('un invité est redirigé vers la connexion', function () {
    $this->get(route('metriques.index'))->assertRedirect(route('login'));
});

test('le professeur voit ses métriques, filtrées par nom et par pilier', function () {
    $professeur = Professeur::factory()->create();
    Metrique::factory()->create(['id_prof' => $professeur->id_prof, 'nom' => 'Rappel des définitions', 'pilier_cognitif' => Pilier::Memorisation]);
    Metrique::factory()->create(['id_prof' => $professeur->id_prof, 'nom' => 'Justification', 'pilier_cognitif' => Pilier::Logique]);
    Metrique::factory()->create(['nom' => 'Métrique d’un autre professeur']);

    $this->actingAs($professeur, 'professeur');

    $this->get(route('metriques.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('metriques/Index')
            ->where('total', 2)
            ->has('metriques', 2)
            ->has('piliers', 5)
            ->where('metriques.0.evaluations_count', 0));

    $this->get(route('metriques.index', ['search' => 'rappel']))
        ->assertInertia(fn ($page) => $page->has('metriques', 1)->where('metriques.0.nom', 'Rappel des définitions'));

    $this->get(route('metriques.index', ['pilier' => 'Logique']))
        ->assertInertia(fn ($page) => $page->where('filters.pilier', 'Logique')
            ->has('metriques', 1)
            ->where('metriques.0.nom', 'Justification'));
});

test('le professeur crée, modifie et supprime une métrique', function () {
    $professeur = Professeur::factory()->create();
    $this->actingAs($professeur, 'professeur');

    $this->get(route('metriques.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('metriques/Create')->has('indicateurs', 4));

    $this->post(route('metriques.store'), [
        'nom' => 'Concentration soutenue',
        'description' => 'Reste concentré pendant l’exercice.',
        'pilier_cognitif' => 'Compréhension',
    ])->assertRedirect(route('metriques.index'));

    $metrique = Metrique::sole();
    expect($metrique->id_prof)->toBe($professeur->id_prof)
        ->and($metrique->pilier_cognitif)->toBe(Pilier::Comprehension)
        ->and($metrique->indicateur)->toBeNull();

    $this->get(route('metriques.edit', $metrique))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('metriques/Edit')->where('metrique.nom', 'Concentration soutenue'));

    $this->put(route('metriques.update', $metrique), [
        'nom' => 'Confiance estimée',
        'description' => null,
        'pilier_cognitif' => 'Métacognition',
        'indicateur' => 'confiance',
    ])->assertRedirect(route('metriques.index'));

    expect($metrique->refresh()->nom)->toBe('Confiance estimée')
        ->and($metrique->indicateur)->toBe(Indicateur::Confiance);

    $this->delete(route('metriques.destroy', $metrique))->assertRedirect(route('metriques.index'));
    expect(Metrique::count())->toBe(0);
});

test('un indicateur n’est utilisé qu’une fois et seulement en métacognition', function () {
    $professeur = Professeur::factory()->create();
    Metrique::factory()->indicateur(Indicateur::Confiance)->create(['id_prof' => $professeur->id_prof]);
    $this->actingAs($professeur, 'professeur');

    $this->post(route('metriques.store'), [
        'nom' => 'Autre confiance',
        'pilier_cognitif' => 'Métacognition',
        'indicateur' => 'confiance',
    ])->assertSessionHasErrors('indicateur');

    $this->post(route('metriques.store'), [
        'nom' => 'Erreurs vues',
        'pilier_cognitif' => 'Logique',
        'indicateur' => 'erreurs_detectees',
    ])->assertSessionHasErrors('pilier_cognitif');

    $this->get(route('metriques.create'))
        ->assertInertia(fn ($page) => $page->where('indicateursUtilises', ['confiance']));

    // Un autre professeur peut utiliser le même indicateur.
    $this->actingAs(Professeur::factory()->create(), 'professeur')
        ->post(route('metriques.store'), ['nom' => 'Confiance', 'pilier_cognitif' => 'Métacognition', 'indicateur' => 'confiance'])
        ->assertSessionHasNoErrors();
});

test('un professeur ne peut pas modifier la métrique d’un autre', function () {
    $metrique = Metrique::factory()->create();
    $this->actingAs(Professeur::factory()->create(), 'professeur');

    $this->get(route('metriques.edit', $metrique))->assertForbidden();
    $this->put(route('metriques.update', $metrique), ['nom' => 'x', 'pilier_cognitif' => 'Logique'])->assertForbidden();
    $this->delete(route('metriques.destroy', $metrique))->assertForbidden();
});
