<?php

use App\Models\Apprenant;
use App\Models\Professeur;
use App\Models\ResponsableLegal;

function donneesResponsable(array $valeurs = []): array
{
    return [
        'nom' => 'Dupont',
        'prenom' => 'Marc',
        'email' => 'marc.dupont@exemple.fr',
        'telephone' => '06 98 76 54 32',
        ...$valeurs,
    ];
}

function donneesInscription(array $valeurs = []): array
{
    return [
        'nom' => 'Dupont',
        'prenom' => 'Léa',
        'date_naiss' => '2014-05-04',
        'niveau' => 'Sixième',
        'accord_donnees' => true,
        ...$valeurs,
    ];
}

beforeEach(function () {
    $this->withoutVite();
    $this->professeur = Professeur::factory()->create();
    $this->actingAs($this->professeur, 'professeur');
    $this->apprenant = Apprenant::factory()->for($this->professeur)->create();
});

test('le professeur inscrit un apprenant avec plusieurs responsables', function () {
    $this->post(route('apprenants.store'), donneesInscription(['responsables' => [
        donneesResponsable(),
        donneesResponsable(['prenom' => 'Julie', 'telephone' => '+33 6 12 34 56 78', 'mdp' => 'pirate']),
    ]]))->assertSessionHasNoErrors()->assertRedirect(route('apprenants.index'));

    $responsables = Apprenant::where('prenom', 'Léa')->sole()->responsablesLegaux;

    expect($responsables->pluck('prenom')->all())->toBe(['Marc', 'Julie'])
        ->and($responsables[1]->telephone)->toBe('+33612345678')
        ->and($responsables[1]->mdp)->toBeNull();
});

test('les responsables sont facultatifs', function () {
    $this->post(route('apprenants.store'), donneesInscription(['responsables' => []]))->assertSessionHasNoErrors();

    expect(ResponsableLegal::count())->toBe(0);
});

test('la fiche et le formulaire de modification contiennent les responsables', function (string $route) {
    ResponsableLegal::factory()->count(2)->for($this->apprenant)->create();

    $this->get(route($route, $this->apprenant))
        ->assertInertia(fn ($page) => $page
            ->has('apprenant.responsables_legaux', 2)
            ->missing('apprenant.responsables_legaux.0.mdp'));
})->with(['apprenants.show', 'apprenants.edit']);

test('la modification met à jour, ajoute et retire des responsables', function () {
    [$garde, $retire] = ResponsableLegal::factory()->count(2)->for($this->apprenant)->create(['mdp' => 'secret']);
    $mdp = $garde->refresh()->mdp;

    $this->put(route('apprenants.update', $this->apprenant), ['responsables' => [
        donneesResponsable(['id_parent' => $garde->id_parent, 'prenom' => 'Modifié']),
        donneesResponsable(['prenom' => 'Nouveau']),
    ]])->assertSessionHasNoErrors()->assertRedirect(route('apprenants.show', $this->apprenant));

    expect($this->apprenant->responsablesLegaux->pluck('prenom')->all())->toBe(['Modifié', 'Nouveau'])
        ->and($garde->refresh()->prenom)->toBe('Modifié')
        ->and($garde->mdp)->toBe($mdp)
        ->and($retire->fresh())->toBeNull();
});

test('une liste vide retire les responsables, une liste absente les conserve', function () {
    ResponsableLegal::factory()->for($this->apprenant)->create();

    $this->put(route('apprenants.update', $this->apprenant), ['nom' => 'Martin']);
    expect($this->apprenant->responsablesLegaux()->count())->toBe(1);

    $this->put(route('apprenants.update', $this->apprenant), ['responsables' => []]);
    expect($this->apprenant->responsablesLegaux()->count())->toBe(0);
});

test('un responsable invalide est refusé et rien n’est enregistré', function () {
    $this->post(route('apprenants.store'), donneesInscription(['responsables' => [
        donneesResponsable(),
        ['nom' => '', 'prenom' => '', 'email' => 'invalide', 'telephone' => 'abc'],
    ]]))->assertSessionHasErrors([
        'responsables.1.nom', 'responsables.1.prenom', 'responsables.1.email', 'responsables.1.telephone',
    ]);

    expect(Apprenant::count())->toBe(1)->and(ResponsableLegal::count())->toBe(0);
});

test('on ne peut pas modifier le responsable d’un autre apprenant', function () {
    $autre = ResponsableLegal::factory()->create(['prenom' => 'Intact']);
    $donnees = ['responsables' => [donneesResponsable(['id_parent' => $autre->id_parent])]];

    $this->put(route('apprenants.update', $this->apprenant), $donnees)
        ->assertSessionHasErrors('responsables.0.id_parent');
    $this->post(route('apprenants.store'), donneesInscription($donnees))
        ->assertSessionHasErrors('responsables.0.id_parent');
    $this->put(route('apprenants.update', $autre->apprenant), $donnees)->assertNotFound();

    expect($autre->refresh()->prenom)->toBe('Intact')
        ->and($autre->id_appr)->not->toBe($this->apprenant->id_appr);
});
