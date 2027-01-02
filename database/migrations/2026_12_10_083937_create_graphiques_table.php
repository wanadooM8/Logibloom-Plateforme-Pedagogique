<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Les apprenants concernés par un graphique sont dans la table `concerner`.
     */
    public function up(): void
    {
        Schema::create('graphiques', function (Blueprint $table) {
            $table->id('id_graphique');
            $table->json('parametres_json');
            $table->unsignedTinyInteger('type')->comment('1 : ligne, 2 : radar, 3 : barres, 4 : nuage');
            $table->timestamps();
            $table->timestamp('ended_at')->nullable();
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
