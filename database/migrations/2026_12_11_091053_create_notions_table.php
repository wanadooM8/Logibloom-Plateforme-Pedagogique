<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Pas de colonne `etat` : la maîtrise d'une notion dépend de l'apprenant et se calcule à partir de ses notes.
     */
    public function up(): void
    {
        Schema::create('notions', function (Blueprint $table) {
            $table->id('id_notion');
            $table->string('nom', 50);
            $table->string('description', 150)->nullable();
            $table->unsignedTinyInteger('coef_progression')->default(1)->comment('De 1 à 10');
            $table->string('commentaire', 150)->nullable();
            $table->foreignId('id_matiere')->constrained('matieres', 'id_matiere')->cascadeOnDelete();
            $table->foreignId('id_notion_parente')->nullable()->constrained('notions', 'id_notion')->nullOnDelete();
            $table->timestamps();
            $table->timestamp('ended_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notions');
    }
};
