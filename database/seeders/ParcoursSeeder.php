<?php

namespace Database\Seeders;

use App\Models\Parcours;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class ParcoursSeeder extends Seeder
{
    /**
     * Un parcours par professeur, qui contient toutes ses matières.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->with('matieres:id_matiere,id_prof')->each(function (Professeur $professeur): void {
            Parcours::factory()->for($professeur)->create()
                ->matieres()->attach($professeur->matieres);
        });
    }
}
