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
        Schema::create('graphiques', function (Blueprint $table) {
            $table->id('id_graphique');
            $table->json('parametres_JSON');
            $table->string('type');
            $table->foreignId('apprenant_id')->constrained('apprenants', 'id_appr');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graphiques');
    }
};
