<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('apprenants', function (Blueprint $table) {
            $table->id('id_appr');
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naiss');
            $table->string('niveau');
            $table->string('descriptif');
            $table->boolean('accord_donnees')->default(false);
            $table->string('enneagramme')->nullable();
            $table->string('disc')->nullable();
            $table->string('mdp')->nullable(); // A modifier quand l'apprenant aura un compte pour se connecter
            $table->timestamps();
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
