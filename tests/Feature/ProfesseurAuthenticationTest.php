<?php

use App\Models\Professeur;

test('un professeur peut se connecter avec son email et son mot de passe', function () {
    $user = Professeur::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user, 'professeur');
    $response->assertRedirect(route('professeur.dashboard', absolute: false));
});

test('un professeur ne peut pas se connecter avec un mauvais mot de passe', function () {
    $user = Professeur::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'mauvais-mot-de-passe',
    ]);

    $this->assertGuest('professeur');
});
