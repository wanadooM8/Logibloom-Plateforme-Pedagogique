<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Les données métacognitives sont des métriques : `indicateur` désigne celles qu'un calcul utilise
     * (confiance, erreurs détectées, erreurs corrigées, latence du blocage). Une seule par professeur.
     */
    public function up(): void
    {
        Schema::create('metriques', function (Blueprint $table) {
            $table->id('id_metrique');
            $table->string('nom', 50);
            $table->string('description', 150)->nullable();
            $table->string('pilier_cognitif', 15)->comment('Mémorisation, Logique, Compréhension, Métacognition ou Esprit critique');
            $table->string('indicateur', 20)->nullable()->comment('Donnée d\'un calcul (calibrage, TAS, TLB), exclue du score du pilier');
            $table->foreignId('id_prof')->constrained('professeurs', 'id_prof')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['id_prof', 'pilier_cognitif']);
            $table->unique(['id_prof', 'indicateur']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metriques');
    }
};
