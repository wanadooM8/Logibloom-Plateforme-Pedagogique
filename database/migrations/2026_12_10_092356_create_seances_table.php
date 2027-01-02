<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * `id_prof` est ajouté au dictionnaire : il isole les séances de chaque professeur.
     */
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id('id_seance');
            $table->string('titre', 50);
            $table->dateTime('date_debut');
            $table->unsignedSmallInteger('duree')->comment('Durée en minutes');
            $table->foreignId('id_prof')->constrained('professeurs', 'id_prof')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['id_prof', 'date_debut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
