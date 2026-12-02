<?php

use App\Models\Professeur;

test('profile page is displayed', function () {
    $user = Professeur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('profile.edit'));

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = Professeur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'nom' => 'Martin',
            'prenom' => 'Claire',
            'email' => 'test@example.com',
            'telephone' => '06 12 34 56 78',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->nom)->toBe('Martin');
    expect($user->prenom)->toBe('Claire');
    expect($user->telephone)->toBe('06 12 34 56 78');
    expect($user->email)->toBe('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = Professeur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'nom' => 'Martin',
            'prenom' => 'Claire',
            'email' => $user->email,
            'telephone' => $user->telephone,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('user can delete their account', function () {
    $user = Professeur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect($user->fresh())->toBeNull();
});

test('correct password must be provided to delete account', function () {
    $user = Professeur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrors('password')
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh())->not->toBeNull();
});
