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
        Schema::create('metriques', function (Blueprint $table) {
            $table->id('id_metrique');
            $table->string('pilier_cognitif');
            $table->string('nom');
            $table->text('description')->nullable();
            $table->foreignId('professeur_id')->constrained('professeurs', 'id_prof');
            $table->timestamps();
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
