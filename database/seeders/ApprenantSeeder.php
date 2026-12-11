<?php

namespace Database\Seeders;

use App\Models\Apprenant;
use Illuminate\Database\Seeder;
use App\Models\Apprenant;

class ApprenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Apprenant::factory()->count(10)->create();
    }
}
