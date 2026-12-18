<?php

use App\Models\Professeur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('affiche la page de connexion', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

it('connecte un professeur avec des identifiants valides', function () {
    $professeur = Professeur::factory()->create([
        'email' => 'prof@exemple.fr',
        'mdp' => 'motdepasse123',
    ]);

    $this->post(route('login.store'), ['email' => 'prof@exemple.fr', 'password' => 'motdepasse123'])
        ->assertRedirect(route('professeur.dashboard', absolute: false));

    $this->assertAuthenticatedAs($professeur, 'professeur');
});

it('refuse un mauvais mot de passe', function () {
    Professeur::factory()->create(['email' => 'prof@exemple.fr', 'mdp' => 'motdepasse123']);

    $this->post(route('login.store'), ['email' => 'prof@exemple.fr', 'password' => 'mauvais'])
        ->assertSessionHasErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.']);

    $this->assertGuest('professeur');
});

it('exige l’e-mail et le mot de passe', function () {
    $this->post(route('login.store'), [])
        ->assertSessionHasErrors(['email', 'password']);
});

it('limite les tentatives de connexion à 5', function () {
    Professeur::factory()->create(['email' => 'prof@exemple.fr', 'mdp' => 'motdepasse123']);

    foreach (range(1, 5) as $_) {
        $this->post(route('login.store'), ['email' => 'prof@exemple.fr', 'password' => 'faux']);
    }

    $this->post(route('login.store'), ['email' => 'prof@exemple.fr', 'password' => 'motdepasse123'])
        ->assertTooManyRequests();

    $this->assertGuest('professeur');
});

it('déconnecte le professeur', function () {
    $professeur = Professeur::factory()->create();

    $this->actingAs($professeur, 'professeur')
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest('professeur');
});
