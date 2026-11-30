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
        Schema::create('matieres', function (Blueprint $table) {
            $table->id("id_matiere");
            $table->string("nom");
            $table->string("description");
            $table->string("etat");
            $table->timestamps("created_at");
            $table->timestamps("updated_at");
            $table->timestamps("ended_at");
            $table->primary("id_matiere");
            $table->foreignId("id_prof")->constrained("professeurs");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matiere');
    }
};
