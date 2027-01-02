<?php

namespace Database\Seeders;

use App\Models\Professeur;
use App\Models\Seance;
use Illuminate\Database\Seeder;

class SeanceSeeder extends Seeder
{
    /**
     * Quatre séances par professeur, auxquelles participent tous ses apprenants.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->with('apprenants:id_appr,id_prof')->each(function (Professeur $professeur): void {
            foreach (range(4, 1) as $semainesAvant) {
                Seance::factory()->for($professeur)->create(['date_debut' => now()->subWeeks($semainesAvant)->setTime(10, 0)])
                    ->apprenants()->attach($professeur->apprenants);
            }
        });
    }
}
