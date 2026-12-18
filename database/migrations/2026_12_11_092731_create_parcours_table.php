<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Les matières d'un parcours sont dans la table `contenir`.
     */
    public function up(): void
    {
        Schema::create('parcours', function (Blueprint $table) {
            $table->id('id_parcours');
            $table->string('nom', 50);
            $table->string('niveau', 15);
            $table->string('description', 150)->nullable();
            $table->foreignId('id_prof')->constrained('professeurs', 'id_prof')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcours');
    }
};
