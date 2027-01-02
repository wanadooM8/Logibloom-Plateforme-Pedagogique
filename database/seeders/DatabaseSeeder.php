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
     */
    public function run(): void
    {
        $this->call(ProfesseurSeeder::class);

        Professeur::factory()->create([
            'nom' => 'Test',
            'prenom' => 'Professeur',
            'email' => 'test@example.com',
            'mdp' => 'password',
        ]);

        $this->call([MatiereSeeder::class, NotionSeeder::class]);
    }
}
