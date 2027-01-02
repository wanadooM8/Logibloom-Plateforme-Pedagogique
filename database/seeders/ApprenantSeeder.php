<?php

namespace Database\Seeders;

use App\Models\Apprenant;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class ApprenantSeeder extends Seeder
{
    /**
     * Six apprenants par professeur, inscrits à toutes ses matières.
     */
    public function run(): void
    {
        Professeur::query()->select('id_prof')->with('matieres:id_matiere,id_prof')->each(function (Professeur $professeur): void {
            $inscriptions = $professeur->matieres->mapWithKeys(fn ($matiere): array => [
                $matiere->id_matiere => ['date_debut' => now()->subMonths(3)->toDateString(), 'etat' => 2, 'estimation_duree' => 9],
            ]);

            Apprenant::factory()->count(6)->for($professeur)->create()
                ->each(fn (Apprenant $apprenant) => $apprenant->matieres()->attach($inscriptions));
        });
    }
}
