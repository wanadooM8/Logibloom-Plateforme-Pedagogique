<?php

use Inertia\Testing\AssertableInertia as Assert;

it('affiche la page de connexion avec Fortify', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('passwordRequestUrl', route('password.request', [], false)));
});
