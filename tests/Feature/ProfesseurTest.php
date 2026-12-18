<?php

use App\Models\Professeur;
use Illuminate\Support\Facades\DB;

test('la photo du professeur peut être enregistrée', function () {
    $professeur = Professeur::factory()->create();

    $professeur->update(['photo' => 'photos/claire-martin.jpg']);

    expect($professeur->refresh()->photo)->toBe('photos/claire-martin.jpg');
});

test('les passkeys sont rattachées au professeur par son id_prof', function () {
    $professeur = Professeur::factory()->create();
    $autreProfesseur = Professeur::factory()->create();

    DB::table('passkeys')->insert([
        'user_id' => $professeur->id_prof,
        'name' => 'Ordinateur du CDI',
        'credential_id' => 'credential-de-test',
        'credential' => json_encode([]),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect($professeur->passkeys()->count())->toBe(1);
    expect($autreProfesseur->passkeys()->count())->toBe(0);
});
