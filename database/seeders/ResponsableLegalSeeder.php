<?php

namespace Database\Seeders;

use App\Models\Apprenant;
use App\Models\ResponsableLegal;
use Illuminate\Database\Seeder;

class ResponsableLegalSeeder extends Seeder
{
    /**
     * Un responsable légal par apprenant.
     */
    public function run(): void
    {
        Apprenant::query()->select('id_appr')->each(function (Apprenant $apprenant): void {
            ResponsableLegal::factory()->for($apprenant)->create();
        });
    }
}
