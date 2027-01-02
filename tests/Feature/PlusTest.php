<?php

use App\Models\Professeur;

test('un invité est redirigé vers la connexion', function () {
    $this->get(route('professeur.plus'))->assertRedirect(route('login'));
});

test('un professeur connecté voit la page Plus', function () {
    $this->actingAs(Professeur::factory()->create(), 'professeur')
        ->get(route('professeur.plus'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Plus'));
});
