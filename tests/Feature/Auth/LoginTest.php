<?php

use App\Models\Professeur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('affiche la page de connexion', function () {
    $this->get('/connexion')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

it('connecte un professeur avec des identifiants valides', function () {
    $professeur = Professeur::factory()->create([
        'email' => 'prof@exemple.fr',
        'mots_de_passe' => 'motdepasse123',
    ]);

    $this->post('/connexion', ['email' => 'prof@exemple.fr', 'password' => 'motdepasse123'])
        ->assertRedirect('/accueil');

    $this->assertAuthenticatedAs($professeur, 'professeur');
});

it('refuse un mauvais mot de passe', function () {
    Professeur::factory()->create(['email' => 'prof@exemple.fr', 'mots_de_passe' => 'motdepasse123']);

    $this->post('/connexion', ['email' => 'prof@exemple.fr', 'password' => 'mauvais'])
        ->assertSessionHasErrors('auth');

    $this->assertGuest('professeur');
});

it('exige l’e-mail et le mot de passe', function () {
    $this->post('/connexion', [])
        ->assertSessionHasErrors(['email', 'password']);
});

it('bloque après 5 tentatives échouées', function () {
    Professeur::factory()->create(['email' => 'prof@exemple.fr', 'mots_de_passe' => 'motdepasse123']);

    foreach (range(1, 5) as $_) {
        $this->post('/connexion', ['email' => 'prof@exemple.fr', 'password' => 'faux']);
    }

    $this->post('/connexion', ['email' => 'prof@exemple.fr', 'password' => 'motdepasse123'])
        ->assertSessionHasErrors('auth');

    $this->assertGuest('professeur');
});

it('déconnecte le professeur', function () {
    $professeur = Professeur::factory()->create();

    $this->actingAs($professeur, 'professeur')
        ->post('/deconnexion')
        ->assertRedirect('/connexion');

    $this->assertGuest('professeur');
});
