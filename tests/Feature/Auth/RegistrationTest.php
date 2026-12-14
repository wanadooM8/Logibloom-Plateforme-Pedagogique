<?php

use App\Models\Professeur;
use Inertia\Testing\AssertableInertia as Assert;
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

test('registration errors are explained in french on each field', function () {
    Professeur::factory()->create(['email' => 'pris@exemple.fr']);

    $this->from(route('register'))
        ->post(route('register.store'), [
            'nom' => '',
            'prenom' => 'Claire',
            'email' => 'pris@exemple.fr',
            'password' => 'password',
            'password_confirmation' => 'autre-chose',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors([
            'nom' => 'Le champ nom est obligatoire.',
            'email' => 'Un compte existe déjà avec cette adresse e-mail.',
            'password' => 'Les deux mots de passe ne correspondent pas.',
        ]);

    $this->assertGuest('professeur');
});

test('registration screen receives the password rules', function () {
    $this->get(route('register'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Register')
            ->has('passwordRules'));
});
