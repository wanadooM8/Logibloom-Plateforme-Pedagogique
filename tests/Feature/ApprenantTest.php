<?php

use App\Models\Apprenant;
use App\Models\Professeur;

test('un invité ne peut pas accéder aux apprenants', function () {
    $apprenant = Apprenant::factory()->create();

    $this->get(route('apprenants.index'))->assertRedirect(route('login'));
    $this->get(route('apprenants.show', $apprenant))->assertRedirect(route('login'));
    $this->post(route('apprenants.store'))->assertRedirect(route('login'));
    $this->put(route('apprenants.update', $apprenant))->assertRedirect(route('login'));
    $this->delete(route('apprenants.destroy', $apprenant))->assertRedirect(route('login'));

    expect(Apprenant::find($apprenant->id_appr))->not->toBeNull();
});

test('le professeur ne voit que ses apprenants', function () {
    $professeur = Professeur::factory()->create();
    Apprenant::factory()->count(2)->create(['id_prof' => $professeur->id_prof]);
    Apprenant::factory()->create();

    $this->actingAs($professeur, 'professeur')
        ->getJson(route('apprenants.index'))
        ->assertOk()
        ->assertJsonCount(2);
});

test('le professeur crée un apprenant rattaché à lui', function () {
    $professeur = Professeur::factory()->create();

    $this->actingAs($professeur, 'professeur')
        ->postJson(route('apprenants.store'), [
            'nom' => 'Martin',
            'prenom' => 'Léa',
            'date_naiss' => '2012-05-04',
            'niveau' => '5e',
            'descriptif' => 'Élève curieuse',
            'accord_donnees' => true,
        ])
        ->assertCreated();

    expect($professeur->apprenants()->where('nom', 'Martin')->exists())->toBeTrue();
});

test('le professeur ne peut pas accéder aux apprenants d’un autre professeur', function () {
    $professeur = Professeur::factory()->create();
    $apprenant = Apprenant::factory()->create(['nom' => 'Dupont']);

    $this->actingAs($professeur, 'professeur');

    $this->getJson(route('apprenants.show', $apprenant))->assertNotFound();
    $this->putJson(route('apprenants.update', $apprenant), ['nom' => 'Pirate'])->assertNotFound();
    $this->deleteJson(route('apprenants.destroy', $apprenant))->assertNotFound();

    expect($apprenant->fresh()->nom)->toBe('Dupont');
});
