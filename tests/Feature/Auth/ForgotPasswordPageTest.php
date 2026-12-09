<?php

use Inertia\Testing\AssertableInertia as Assert;

it('affiche la page de connexion sans contrôleur', function () {
    $this->get('/connexion')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

it('affiche la page de mot de passe oublié sans contrôleur', function () {
    $this->get('/professor/forgot-password')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/ForgotPassword')
            ->where('requestUrl', '/professor/forgot-password'));
});
