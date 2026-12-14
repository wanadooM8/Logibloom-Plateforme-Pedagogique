<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Un seul responsable légal par apprenant, supprimé avec lui. L'e-mail n'est pas unique :
     * des frères et sœurs ont chacun leur fiche, éventuellement avec le même parent.
     */
    public function up(): void
    {
        Schema::create('responsables_legaux', function (Blueprint $table) {
            $table->id('id_parent');
            $table->string('nom', 50);
            $table->string('prenom', 50);
            $table->string('email', 50);
            $table->string('telephone', 15);
            $table->string('mdp')->nullable(); // Rempli quand le responsable pourra se connecter (hors V1).
            $table->foreignId('id_appr')->unique()->constrained('apprenants', 'id_appr')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsables_legaux');
    }
};
