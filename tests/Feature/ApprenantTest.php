<?php

use App\Models\Apprenant;
use App\Models\Professeur;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Schema;

/* Helpers */

function donneesApprenant(array $overrides = []): array
{
    return array_merge([
        'nom' => 'Doe',
        'prenom' => 'John',
        'date_naiss' => '2000-01-01',
        'niveau' => 'Débutant',
        'descriptif' => 'Un apprenant motivé.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
        'mdp' => bcrypt('password'),
    ], $overrides);
}

function donneesApprenantInvalides(): array
{
    return [
        'nom' => '',
        'prenom' => '',
        'date_naiss' => 'invalid-date',
        'niveau' => '',
        'descriptif' => '',
        'accord_donnees' => 'not-a-boolean',
    ];
}

const ID_INEXISTANT = 999999;

beforeEach(function () {
    $this->actingAs(Professeur::factory()->create(), 'professeur');
});

/* Structure de la table et du modèle */

test('la-table-apprenant-a-les-bonnes-colonnes', function () {
    expect(Schema::hasColumns('apprenants', [
        'id_appr', 'nom', 'prenom', 'date_naiss', 'niveau',
        'descriptif', 'accord_donnees', 'enneagramme', 'disc', 'mdp',
    ]))->toBeTrue();
});

test('la-table-apprenant-a-les-bonnes-relations', function () {
    $apprenant = Apprenant::factory()->create();
    expect($apprenant->matieres)->toBeInstanceOf(Collection::class);
});

/* Clé primaire */

describe('cle primaire', function () {
    test('est id_appr, auto-incrémentée et de type entier', function () {
        $model = new Apprenant;

        expect($model->getKeyName())->toBe('id_appr')
            ->and($model->getIncrementing())->toBeTrue()
            ->and($model->getKeyType())->toBe('int');
    });

    test('est remplie automatiquement et unique', function () {
        [$a1, $a2] = Apprenant::factory()->count(2)->create();

        expect($a1->id_appr)->not->toBeNull()
            ->and($a1->id_appr)->not->toBe($a2->id_appr);
    });
});

/* Mot de passe */

test('le-mot-de-passe-de-la-table-apprenant-est-cache', function () {
    $apprenant = Apprenant::factory()->create();
    expect($apprenant->toArray())->not->toHaveKey('mdp');
});

/* Pages accessibles (GET) */

describe('pages', function () {
    beforeEach(function () {
        $this->withoutVite();
        $this->apprenant = Apprenant::factory()->create();
    });

    dataset('pages', [
        'liste' => ['/apprenants', 'apprenants/index', 'apprenants'],
        'création' => ['/apprenants/create', 'apprenants/create', null],
        'visualisation' => [fn (Apprenant $apprenant) => "/apprenants/{$apprenant->id_appr}", 'apprenants/show', 'apprenant'],
        'modification' => [fn (Apprenant $apprenant) => "/apprenants/{$apprenant->id_appr}/edit", 'apprenants/edit', 'apprenant'],
    ]);

    test('est accessible avec le bon composant Inertia', function ($url, $component, $prop) {
        $url = $url instanceof Closure ? $url($this->apprenant) : $url;

        $this->get($url)
            ->assertStatus(200)
            ->assertInertia(fn ($page) => $prop
                ? $page->component($component)->has($prop)
                : $page->component($component));
    })->with('pages');
});

/* Création */

test('la-creation-dun-apprenant-fonctionne', function () {
    $this->post('/apprenants', donneesApprenant())
        ->assertRedirect(route('apprenants.index'));

    $this->assertDatabaseHas('apprenants', ['nom' => 'Doe', 'prenom' => 'John']);
});

/* Modification */

test('la-modification-dun-apprenant-fonctionne', function () {
    $apprenant = Apprenant::factory()->create();
    $data = donneesApprenant([
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'date_naiss' => '1995-05-15',
        'niveau' => 'Avancé',
        'descriptif' => 'Une apprenante motivée.',
        'mdp' => bcrypt('newpassword'),
    ]);

    $this->put("/apprenants/{$apprenant->id_appr}", $data)->assertStatus(200);

    $this->assertDatabaseHas('apprenants', [
        'id_appr' => $apprenant->id_appr,
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'niveau' => 'Avancé',
    ]);
});

/* Suppression */

test('la-suppression-dun-apprenant-fonctionne', function () {
    $apprenant = Apprenant::factory()->create();

    $this->delete("/apprenants/{$apprenant->id_appr}")->assertStatus(200);

    $this->assertDatabaseMissing('apprenants', ['id_appr' => $apprenant->id_appr]);
});

/* Données invalides */

test('la-creation-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $this->postJson('/apprenants', donneesApprenantInvalides())->assertStatus(422);
});

test('la-modification-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $apprenant = Apprenant::factory()->create();

    $this->putJson("/apprenants/{$apprenant->id_appr}", donneesApprenantInvalides())
        ->assertStatus(422);
});

/* Apprenant inexistant */

test('une-requete-sur-un-apprenant-inexistant-renvoie-404', function (string $method) {
    $data = $method === 'put' ? donneesApprenant() : [];

    $this->{$method}('/apprenants/'.ID_INEXISTANT, $data)->assertStatus(404);
})->with(['get', 'put', 'delete']);
