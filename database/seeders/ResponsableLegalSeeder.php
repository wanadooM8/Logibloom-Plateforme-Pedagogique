<?php

namespace Database\Seeders;

use App\Models\Apprenant;
use App\Models\ResponsableLegal;
use Illuminate\Database\Seeder;

class ResponsableLegalSeeder extends Seeder
{
    /**
     * Un ou deux responsables légaux par apprenant.
     */
    public function run(): void
    {
        Apprenant::query()->select('id_appr')->each(function (Apprenant $apprenant): void {
            ResponsableLegal::factory()->count(fake()->numberBetween(1, 2))->for($apprenant)->create();
        });
    }
}
