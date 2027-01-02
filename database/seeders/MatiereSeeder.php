<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    /**
     * Trois matières par professeur.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->each(function (Professeur $professeur): void {
            foreach (['Mathématiques', 'Français', 'Histoire-Géographie'] as $nom) {
                Matiere::factory()->for($professeur)->create(['nom' => $nom]);
            }
        });
    }
}
