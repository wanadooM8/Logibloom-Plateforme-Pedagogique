<?php

use App\Models\Apprenant;
use App\Models\Matiere;
use App\Models\Notion;
use App\Models\Professeur;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->withoutVite();
    $this->professeur = Professeur::factory()->create();
    $this->matiere = Matiere::factory()->for($this->professeur)->create();
    $this->notion = Notion::factory()->for($this->matiere)->create();
    $this->notionAutreProf = Notion::factory()->create();

    $this->donnees = fn (array $valeurs = []): array => [
        'nom' => 'Fractions',
        'description' => null,
        'coef_progression' => 5,
        'commentaire' => null,
        'matiere_id' => $this->matiere->id_matiere,
        ...$valeurs,
    ];
});

test('un visiteur est redirigé vers la connexion', function (string $methode, string $route) {
    $parametres = in_array($route, ['notions.index', 'notions.create', 'notions.store']) ? [] : $this->notion;

    $this->{$methode}(route($route, $parametres))->assertRedirect(route('login'));
    $this->assertModelExists($this->notion);
})->with([
    ['get', 'notions.index'],
    ['get', 'notions.create'],
    ['post', 'notions.store'],
    ['get', 'notions.show'],
    ['get', 'notions.edit'],
    ['put', 'notions.update'],
    ['delete', 'notions.destroy'],
]);

test('la liste ne contient que les notions du professeur', function () {
    $this->actingAs($this->professeur)->get(route('notions.index'))
        ->assertInertia(fn ($page) => $page
            ->component('notions/index')
            ->has('notions', 1)
            ->where('notions.0.id_notion', $this->notion->id_notion)
            ->where('notions.0.matiere.nom', $this->matiere->nom));
});

test('le formulaire de création ne propose que les matières du professeur', function () {
    $this->actingAs($this->professeur)->get(route('notions.create'))
        ->assertInertia(fn ($page) => $page
            ->component('notions/create')
            ->has('matieres', 1)
            ->where('matieres.0.id_matiere', $this->matiere->id_matiere));
});

test('un professeur peut ajouter une notion', function () {
    $this->actingAs($this->professeur)
        ->post(route('notions.store'), ($this->donnees)())
        ->assertRedirect(route('notions.index'));

    $this->assertDatabaseHas('notions', ['nom' => 'Fractions', 'description' => '']);
});

test('les données invalides sont refusées', function (array $valeurs, string $champ) {
    $this->actingAs($this->professeur)
        ->post(route('notions.store'), ($this->donnees)($valeurs))
        ->assertSessionHasErrors($champ);

    $this->assertDatabaseMissing('notions', ['nom' => 'Fractions']);
})->with([
    'coefficient trop petit' => [['coef_progression' => 0], 'coef_progression'],
    'coefficient trop grand' => [['coef_progression' => 101], 'coef_progression'],
    'matière inexistante' => [['matiere_id' => 99999], 'matiere_id'],
    'nom vide' => [['nom' => ''], 'nom'],
]);

test('une notion ne peut pas être rattachée à la matière d\'un autre professeur', function () {
    $donnees = ($this->donnees)(['matiere_id' => $this->notionAutreProf->matiere_id]);

    $this->actingAs($this->professeur);
    $this->post(route('notions.store'), $donnees)->assertSessionHasErrors('matiere_id');
    $this->put(route('notions.update', $this->notion), $donnees)->assertSessionHasErrors('matiere_id');
});

test('un professeur peut consulter et modifier sa notion', function () {
    $this->actingAs($this->professeur);

    $this->get(route('notions.show', $this->notion))
        ->assertInertia(fn ($page) => $page->component('notions/show')->where('notions.nom', $this->notion->nom));
    $this->get(route('notions.edit', $this->notion))
        ->assertInertia(fn ($page) => $page->component('notions/edit')->has('matieres', 1));
    $this->put(route('notions.update', $this->notion), ($this->donnees)(['nom' => 'Décimaux']))
        ->assertRedirect(route('notions.index'));

    expect($this->notion->refresh()->nom)->toBe('Décimaux');
});

test('un professeur ne peut pas accéder à la notion d\'un autre', function () {
    $this->actingAs($this->professeur);

    $this->get(route('notions.show', $this->notionAutreProf))->assertForbidden();
    $this->get(route('notions.edit', $this->notionAutreProf))->assertForbidden();
    $this->put(route('notions.update', $this->notionAutreProf), ($this->donnees)())->assertForbidden();
    $this->delete(route('notions.destroy', $this->notionAutreProf))->assertForbidden();

    $this->assertModelExists($this->notionAutreProf);
});

test('un professeur peut supprimer sa notion', function () {
    $this->actingAs($this->professeur)
        ->delete(route('notions.destroy', $this->notion))
        ->assertRedirect(route('notions.index'));

    $this->assertModelMissing($this->notion);
});

test('une notion avec des sous-notions n\'est pas supprimée', function () {
    Notion::factory()->for($this->matiere)->create(['notion_id' => $this->notion->id_notion]);

    $this->actingAs($this->professeur)
        ->from(route('notions.show', $this->notion))
        ->delete(route('notions.destroy', $this->notion))
        ->assertRedirect(route('notions.show', $this->notion));

    $this->assertModelExists($this->notion);
});

test('une notion évaluée n\'est pas supprimée', function () {
    $seance = DB::table('seances')->insertGetId([
        'titre' => 'Séance 1',
        'date_debut' => '2027-01-01 10:00:00',
        'duree' => '01:00:00',
    ], 'id_seance');
    DB::table('evaluer_n_s')->insert([
        'max_note' => 20,
        'note' => 12,
        'coef' => 1,
        'apprenant_id' => Apprenant::factory()->create()->id_appr,
        'notion_id' => $this->notion->id_notion,
        'seance_id' => $seance,
    ]);

    $this->actingAs($this->professeur)
        ->from(route('notions.index'))
        ->delete(route('notions.destroy', $this->notion))
        ->assertRedirect(route('notions.index'));

    $this->assertModelExists($this->notion);
});

test('la liste des apprenants répond', function () {
    Apprenant::factory()->create();

    $this->get(route('apprenants.index'))->assertOk();
});

test('le seeder crée des notions pour le professeur de test', function () {
    $this->seed(DatabaseSeeder::class);

    $professeur = Professeur::query()->where('email', 'test@example.com')->firstOrFail();
    expect(Notion::query()->whereRelation('matiere', 'id_prof', $professeur->id_prof)->count())->toBe(12);
});
