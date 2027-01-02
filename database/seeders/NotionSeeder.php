<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Database\Seeder;

class NotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Matiere::all()->each(
            fn (Matiere $matiere) => Notion::factory()->count(4)->create([
                'matiere_id' => $matiere->getKey(),
            ]),
        );
    }
}
