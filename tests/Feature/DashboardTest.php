<?php

use App\Models\Professeur;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('un professeur connecté peut voir le tableau de bord', function () {
    $this->actingAs(Professeur::factory()->create());

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('les informations du professeur sont partagées avec la vue', function () {
    $professeur = Professeur::factory()->create();

    $response = $this->actingAs($professeur)->get(route('dashboard'));

    $response->assertInertia(fn ($page) => $page
        ->where('auth.user.id_prof', $professeur->id_prof)
        ->where('auth.user.nom', $professeur->nom)
        ->where('auth.user.prenom', $professeur->prenom)
        ->missing('auth.user.mdp')
    );
});
