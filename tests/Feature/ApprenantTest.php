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
        'niveau' => 'Sixième',
        'descriptif' => 'Un apprenant motivé.',
        'accord_donnees' => true,
        'enneagramme' => null,
        'disc' => null,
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
    $this->professeur = Professeur::factory()->create();
    $this->actingAs($this->professeur, 'professeur');
});

function apprenantDuProfesseur(Professeur $professeur, array $attributs = []): Apprenant
{
    return Apprenant::factory()->create(['id_prof' => $professeur->id_prof, ...$attributs]);
}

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
        $this->apprenant = apprenantDuProfesseur($this->professeur);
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

    $this->assertDatabaseHas('apprenants', [
        'nom' => 'Doe',
        'prenom' => 'John',
        'id_prof' => $this->professeur->id_prof,
    ]);
});

/* Modification */

test('la-modification-dun-apprenant-fonctionne', function () {
    $apprenant = apprenantDuProfesseur($this->professeur);
    $data = donneesApprenant([
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'date_naiss' => '1995-05-15',
        'niveau' => 'Cinquième',
        'descriptif' => 'Une apprenante motivée.',
    ]);

    $this->put("/apprenants/{$apprenant->id_appr}", $data)
        ->assertRedirect(route('apprenants.show', $apprenant));

    $this->assertDatabaseHas('apprenants', [
        'id_appr' => $apprenant->id_appr,
        'nom' => 'Smith',
        'prenom' => 'Jane',
        'niveau' => 'Cinquième',
    ]);
});

/* Suppression */

test('la-suppression-dun-apprenant-fonctionne', function () {
    $apprenant = apprenantDuProfesseur($this->professeur);

    $this->delete("/apprenants/{$apprenant->id_appr}")->assertRedirect(route('apprenants.index'));

    $this->assertDatabaseMissing('apprenants', ['id_appr' => $apprenant->id_appr]);
});

/* Données invalides */

test('la-creation-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $this->postJson('/apprenants', donneesApprenantInvalides())->assertStatus(422);
});

test('la-modification-dun-apprenant-invalide-renvoie-une-erreur', function () {
    $apprenant = apprenantDuProfesseur($this->professeur);

    $this->putJson("/apprenants/{$apprenant->id_appr}", donneesApprenantInvalides())
        ->assertStatus(422);
});

/* Apprenant inexistant */

test('une-requete-sur-un-apprenant-inexistant-renvoie-404', function (string $method) {
    $data = $method === 'put' ? donneesApprenant() : [];

    $this->{$method}('/apprenants/'.ID_INEXISTANT, $data)->assertStatus(404);
})->with(['get', 'put', 'delete']);

/* Isolation entre professeurs */

test('un-invite-est-redirige-vers-la-connexion', function () {
    auth('professeur')->logout();
    $apprenant = Apprenant::factory()->create();

    $this->get(route('apprenants.index'))->assertRedirect(route('login'));
    $this->get(route('apprenants.show', $apprenant))->assertRedirect(route('login'));
    $this->post(route('apprenants.store'))->assertRedirect(route('login'));
    $this->put(route('apprenants.update', $apprenant))->assertRedirect(route('login'));
    $this->delete(route('apprenants.destroy', $apprenant))->assertRedirect(route('login'));

    expect($apprenant->fresh())->not->toBeNull();
});

test('le-professeur-ne-voit-que-ses-apprenants', function () {
    $this->withoutVite();
    apprenantDuProfesseur($this->professeur);
    apprenantDuProfesseur($this->professeur);
    Apprenant::factory()->create();

    $this->get(route('apprenants.index'))
        ->assertInertia(fn ($page) => $page->has('apprenants', 2));
});

test('le-professeur-ne-peut-pas-acceder-aux-apprenants-dun-autre', function () {
    $apprenant = Apprenant::factory()->create(['nom' => 'Dupont']);

    $this->get(route('apprenants.show', $apprenant))->assertNotFound();
    $this->get(route('apprenants.edit', $apprenant))->assertNotFound();
    $this->put(route('apprenants.update', $apprenant), ['nom' => 'Pirate'])->assertNotFound();
    $this->delete(route('apprenants.destroy', $apprenant))->assertNotFound();

    expect($apprenant->fresh()->nom)->toBe('Dupont');
});
