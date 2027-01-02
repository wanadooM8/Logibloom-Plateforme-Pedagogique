<?php

namespace Database\Seeders;

use App\Enums\Indicateur;
use App\Models\EvaluerM;
use App\Models\EvaluerN;
use App\Models\Metrique;
use App\Models\Seance;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    /**
     * À chaque séance, chaque participant reçoit une note sur deux notions et une valeur pour
     * chaque métrique de son professeur.
     */
    public function run(): void
    {
        Seance::query()
            ->select(['id_seance', 'id_prof'])
            ->with([
                'apprenants:id_appr',
                'professeur:id_prof',
                'professeur.matieres:id_matiere,id_prof',
                'professeur.matieres.notions:id_notion,id_matiere',
                'professeur.metriques:id_metrique,id_prof,indicateur',
            ])
            ->each(function (Seance $seance): void {
                $notions = $seance->professeur->matieres->flatMap->notions;
                $metriques = $seance->professeur->metriques;

                foreach ($seance->apprenants as $apprenant) {
                    $cle = ['id_appr' => $apprenant->id_appr, 'id_seance' => $seance->id_seance];

                    foreach ($notions->random(min(2, $notions->count())) as $notion) {
                        EvaluerN::factory()->create([...$cle, 'id_notion' => $notion->id_notion]);
                    }

                    $erreursDetectees = fake()->numberBetween(0, 5);

                    foreach ($metriques as $metrique) {
                        EvaluerM::factory()->create([
                            ...$cle,
                            'id_metrique' => $metrique->id_metrique,
                            ...$this->valeur($metrique, $erreursDetectees),
                        ]);
                    }
                }
            });
    }

    /**
     * Valeur cohérente selon la métrique : note sur 20, ou donnée d'un calcul métacognitif.
     *
     * @return array<string, int|float|null>
     */
    private function valeur(Metrique $metrique, int $erreursDetectees): array
    {
        return match ($metrique->indicateur) {
            null => [],
            Indicateur::Confiance => ['max_note' => 100, 'note' => fake()->numberBetween(20, 100)],
            Indicateur::ErreursDetectees => ['note' => $erreursDetectees],
            Indicateur::ErreursCorrigees => ['note' => fake()->numberBetween(0, $erreursDetectees)],
            Indicateur::LatenceBlocage => ['max_note' => 60, 'note' => fake()->optional(0.8)->numberBetween(0, 20)],
        };
    }
}
