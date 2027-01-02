<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    private const MATIERES = [
        'Mathématiques' => 'Nombres, calcul, géométrie et gestion de données au collège.',
        'Français' => 'Grammaire, conjugaison, orthographe, lecture et écriture au collège.',
        'Histoire-Géographie' => 'Grandes périodes historiques et étude des territoires au collège.',
    ];

    /**
     * Trois matières par professeur.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->each(function (Professeur $professeur): void {
            foreach (self::MATIERES as $nom => $description) {
                Matiere::factory()->for($professeur)->create(['nom' => $nom, 'description' => $description]);
            }
        });
    }
}
