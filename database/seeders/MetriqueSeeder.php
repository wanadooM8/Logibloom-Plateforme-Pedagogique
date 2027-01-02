<?php

namespace Database\Seeders;

use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Metrique;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class MetriqueSeeder extends Seeder
{
    /**
     * Une métrique par pilier et par professeur, plus les métriques des calculs métacognitifs.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->each(function (Professeur $professeur): void {
            foreach (Pilier::cases() as $pilier) {
                Metrique::factory()->for($professeur)->create(['pilier_cognitif' => $pilier]);
            }

            foreach (Indicateur::cases() as $indicateur) {
                Metrique::factory()->for($professeur)->indicateur($indicateur)->create();
            }
        });
    }
}
