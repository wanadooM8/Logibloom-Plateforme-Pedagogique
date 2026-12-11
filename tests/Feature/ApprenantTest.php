<?php


/* Tests pour les colonnes de la table apprenants */

test('la-table-apprenant-a-les-bonnes-colonnes', function () {
    $this->assertTrue(Schema::hasColumns('apprenants', [
        'id_appr',
        'nom',
        'prenom',
        'date_naiss',
        'niveau',
        'descriptif',
        'accord_donnees',
        'enneagramme',
        'disc',
        'mdp',
    ]));
});

test('la-table-apprenant-a-les-bonnes-relations', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $apprenant->formations);
});


/* Tests pour la clé primaire de la table apprenants */

test('la-cle-primaire-de-la-table-apprenant-est-id_appr', function () {
    $primaryKey = (new \App\Models\Apprenant())->getKeyName();
    $this->assertEquals('id_appr', $primaryKey);
});

test('la-cle-primaire-de-la-table-apprenant-est-auto-increment', function () {
    $isAutoIncrementing = (new \App\Models\Apprenant())->getIncrementing();
    $this->assertTrue($isAutoIncrementing);
});

test('la-cle-primaire-de-la-table-apprenant-est-de-type-entier', function () {
    $keyType = (new \App\Models\Apprenant())->getKeyType();
    $this->assertEquals('int', $keyType);
});

test('la-cle-primaire-de-la-table-apprenant-est-remplie-automatiquement', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $this->assertNotNull($apprenant->id_appr);
});

test('la-cle-primaire-de-la-table-apprenant-est-unique', function () {
    $apprenant1 = \App\Models\Apprenant::factory()->create();
    $apprenant2 = \App\Models\Apprenant::factory()->create();
    $this->assertNotEquals($apprenant1->id_appr, $apprenant2->id_appr);
});


/* Tests pour le mot de passe de la table apprenants */

test('le-mot-de-passe-de-la-table-apprenant-est-cache', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $this->assertArrayNotHasKey('mdp', $apprenant->toArray());
});



/* Tests pour la liste des apprenants */

test('la-liste-des-apprenants-est-accessible', function () {
    $response = $this->get('/apprenants');
    $response->assertStatus(200);
});

test('la-liste-des-apprenants-est-accessible-avec-inertia', function () {
    $response = $this->get('/apprenants');
    $response->assertInertia(fn ($page) => $page
        ->component('apprenants/index')
        ->has('apprenants'));
});


/* Tests pour la création d'un apprenant */

test('la-creation-dun-apprenant-est-accessible', function () {
    $response = $this->get('/apprenants/create');
    $response->assertStatus(200);
});

test('la-creation-dun-apprenant-est-accessible-avec-inertia', function () {
    $response = $this->get('/apprenants/create');
    $response->assertInertia(fn ($page) => $page
        ->component('apprenants/create'));
});

test('la-creation-dun-apprenant-fonctionne', function () {
    $apprenantData = [
        'nom' => 'Doe',
        'prenom' => 'John',
        'date_naiss' => '2000-01-01',
        'niveau' => 'Débutant',
        'descriptif' => 'Un apprenant motivé.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
        'mdp' => bcrypt('password'),
    ];

    $response = $this->post('/apprenants', $apprenantData);
    $response->assertStatus(201);

    $this->assertDatabaseHas('apprenants', [
        'nom' => 'Doe',
        'prenom' => 'John',
    ]);
});

test('la-creation-dun-apprenant-fonctionne-avec-inertia', function () {
    $apprenantData = [
        'nom' => 'Doe',
        'prenom' => 'John',
        'date_naiss' => '2000-01-01',
        'niveau' => 'Débutant',
        'descriptif' => 'Un apprenant motivé.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
        'mdp' => bcrypt('password'),
    ];

    $response = $this->post('/apprenants', $apprenantData);
    $response->assertStatus(201);

    $this->assertDatabaseHas('apprenants', [
        'nom' => 'Doe',
        'prenom' => 'John',
    ]);
});


/* Tests pour la visualisation d'un apprenant */

test('la-visualisation-dun-apprenant-est-accessible', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->get("/apprenants/{$apprenant->id_appr}");
    $response->assertStatus(200);
});

test('la-visualisation-dun-apprenant-est-accessible-avec-inertia', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->get("/apprenants/{$apprenant->id_appr}");
    $response->assertInertia(fn ($page) => $page
        ->component('apprenants/show')
        ->has('apprenant'));
});


/* Tests pour la modification d'un apprenant */

test('la-modification-dun-apprenant-est-accessible', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->get("/apprenants/{$apprenant->id_appr}/edit");
    $response->assertStatus(200);
});

test('la-modification-dun-apprenant-est-accessible-avec-inertia', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->get("/apprenants/{$apprenant->id_appr}/edit");
    $response->assertInertia(fn ($page) => $page
        ->component('apprenants/edit')
        ->has('apprenant'));
});

test('la-modification-dun-apprenant-fonctionne-avec-inertia', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $updatedData = [
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'date_naiss' => '1995-05-15',
        'niveau' => 'Intermédiaire',
        'descriptif' => 'Une apprenante motivée.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
        'mdp' => bcrypt('newpassword'),
    ];

    $response = $this->put("/apprenants/{$apprenant->id_appr}", $updatedData);
    $response->assertStatus(200);

    $this->assertDatabaseHas('apprenants', [
        'id_appr' => $apprenant->id_appr,
        'nom' => 'Smith',
        'prenom' => 'Jane',
    ]);
});


/* Tests pour la suppression d'un apprenant */

test('la-suppression-dun-apprenant-fonctionne', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->delete("/apprenants/{$apprenant->id_appr}");
    $response->assertStatus(200);

    $this->assertDatabaseMissing('apprenants', [
        'id_appr' => $apprenant->id_appr,
    ]);
});

test('la-suppression-dun-apprenant-fonctionne-avec-inertia', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $response = $this->delete("/apprenants/{$apprenant->id_appr}");
    $response->assertStatus(200);

    $this->assertDatabaseMissing('apprenants', [
        'id_appr' => $apprenant->id_appr,
    ]);
});


/* Tests pour les données invalides */

test('la-creation-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $invalidData = [
        'nom' => '',
        'prenom' => '',
        'date_naiss' => 'invalid-date',
        'niveau' => '',
        'descriptif' => '',
        'accord_donnees' => 'not-a-boolean',
    ];

    $response = $this->post('/apprenants', $invalidData);
    $response->assertStatus(422);
});

test('la-modification-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $apprenant = \App\Models\Apprenant::factory()->create();
    $invalidData = [
        'nom' => '',
        'prenom' => '',
        'date_naiss' => 'invalid-date',
        'niveau' => '',
        'descriptif' => '',
        'accord_donnees' => 'not-a-boolean',
    ];

    $response = $this->put("/apprenants/{$apprenant->id_appr}", $invalidData);
    $response->assertStatus(422);
});

test('la-suppression-dun-apprenant-inexistant-renvoie-une-erreur', function () {
    $response = $this->delete('/apprenants/999999');
    $response->assertStatus(404);
});

test('la-visualisation-dun-apprenant-inexistant-renvoie-une-erreur', function () {
    $response = $this->get('/apprenants/999999');
    $response->assertStatus(404);
});

test('la-modification-dun-apprenant-inexistant-renvoie-une-erreur', function () {
    $updatedData = [
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'date_naiss' => '1995-05-15',
        'niveau' => 'Intermédiaire',
        'descriptif' => 'Une apprenante motivée.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
        'mdp' => bcrypt('newpassword'),
    ];

    $response = $this->put('/apprenants/999999', $updatedData);
    $response->assertStatus(404);
});

test('l-affichage-dun-identifiant-inexistant-renvoie-une-erreur', function () {
    $response = $this->get('/apprenants/999999');
    $response->assertStatus(404);
});



