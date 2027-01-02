<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professeur = Professeur::query()->where('email', 'test@example.com')->firstOrFail();

        Matiere::factory()->count(3)->for($professeur)->create();
    }
}
