<?php

use App\Models\Apprenant;

test('un invité ne peut pas accéder aux apprenants', function () {
    $apprenant = Apprenant::factory()->create();

    $this->get(route('apprenants.index'))->assertRedirect(route('login'));
    $this->get(route('apprenants.show', $apprenant))->assertRedirect(route('login'));
    $this->post(route('apprenants.store'))->assertRedirect(route('login'));
    $this->put(route('apprenants.update', $apprenant))->assertRedirect(route('login'));
    $this->delete(route('apprenants.destroy', $apprenant))->assertRedirect(route('login'));

    expect(Apprenant::find($apprenant->id_appr))->not->toBeNull();
});
