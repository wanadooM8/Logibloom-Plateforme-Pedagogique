<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Les apprenants sont rattachés aux matières par la table `inscrire`, qui porte leur état d'avancement.
     */
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id('id_matiere');
            $table->string('nom');
            $table->string('description');
            $table->string('etat');
            $table->date('date_debut');
            $table->floatval('estimation_duree');
            $table->timestamps();
            $table->timestamp('ended_at')->nullable();
            $table->foreignId('id_prof')->constrained('professeurs', 'id_prof');
            $table->foreignId('id_appr')->constrained('apprenants', 'id_appr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};
