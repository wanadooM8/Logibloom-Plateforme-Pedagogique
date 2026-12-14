<?php

namespace Database\Seeders;

use App\Models\Professeur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * L'ordre compte : chaque seeder s'appuie sur les données des précédents.
     */
    public function run(): void
    {
        Professeur::factory()->create([
            'nom' => 'Test',
            'prenom' => 'Professeur',
            'email' => 'test@example.com',
            'mdp' => 'password',
        ]);

        $this->call([
            ProfesseurSeeder::class,
            MatiereSeeder::class,
            NotionSeeder::class,
            ParcoursSeeder::class,
            MetriqueSeeder::class,
            ApprenantSeeder::class,
            ResponsableLegalSeeder::class,
            SeanceSeeder::class,
            EvaluationSeeder::class,
            GraphiqueSeeder::class,
        ]);
    }
}
