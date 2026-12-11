<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcours', function (Blueprint $table) {
            $table->id('id_parcours');
            $table->string('nom');
            $table->string('niveau');
            $table->text('description')->nullable();
            $table->foreignId('professeur_id')->constrained('professeurs', 'id_prof');
            $table->foreignId('matiere_id')->constrained('matieres', 'id_matiere');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcours');
    }
};
