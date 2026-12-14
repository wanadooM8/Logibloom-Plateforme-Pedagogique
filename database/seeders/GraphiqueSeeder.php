<?php

namespace Database\Seeders;

use App\Models\Graphique;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class GraphiqueSeeder extends Seeder
{
    /**
     * Un graphique radar des piliers pour le premier apprenant de chaque professeur.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->with('apprenants:id_appr,id_prof')->each(function (Professeur $professeur): void {
            $apprenant = $professeur->apprenants->first();

            if ($apprenant !== null) {
                Graphique::factory()->create(['type' => 2])->apprenants()->attach($apprenant);
            }
        });
    }
}
