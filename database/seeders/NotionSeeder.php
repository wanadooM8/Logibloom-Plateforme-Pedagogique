<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Database\Seeder;

class NotionSeeder extends Seeder
{
    /**
     * Trois notions par matière, dont la première est découpée en une sous-notion.
     */
    public function run(): void
    {
        Matiere::query()->select('id_matiere')->each(function (Matiere $matiere): void {
            $notions = Notion::factory()->count(3)->for($matiere)->create();

            Notion::factory()->for($matiere)->create(['id_notion_parente' => $notions->first()?->id_notion]);
        });
    }
}
