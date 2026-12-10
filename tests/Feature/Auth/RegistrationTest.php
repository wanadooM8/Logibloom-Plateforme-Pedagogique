<?php

use App\Models\Professeur;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'nom' => 'Martin',
        'prenom' => 'Claire',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('professeur.dashboard', absolute: false));

    $professeur = Professeur::where('email', 'test@example.com')->firstOrFail();

    expect($professeur->nom)->toBe('Martin');
    expect($professeur->prenom)->toBe('Claire');
});
