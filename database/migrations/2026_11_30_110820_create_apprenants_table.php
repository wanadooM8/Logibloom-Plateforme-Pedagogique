<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * `id_prof` est ajouté au dictionnaire : il isole les apprenants de chaque professeur.
     */
    public function up(): void
    {
        Schema::create('apprenants', function (Blueprint $table) {
            $table->id('id_appr');
            $table->string('nom', 50);
            $table->string('prenom', 50);
            $table->date('date_naiss');
            $table->string('niveau', 10);
            $table->string('descriptif', 150)->nullable();
            $table->string('mdp')->nullable(); // Rempli quand l'apprenant pourra se connecter (hors V1).
            $table->string('disc', 15)->nullable();
            $table->string('enneagramme', 15)->nullable();
            $table->boolean('accord_donnees')->default(false);
            $table->foreignId('id_prof')->constrained('professeurs', 'id_prof')->cascadeOnDelete();
            $table->timestamps();
            $table->timestamp('ended_at')->nullable();

            $table->index(['id_prof', 'nom', 'prenom']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apprenants');
    }
};
