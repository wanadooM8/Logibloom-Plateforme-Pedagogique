<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    //Create a migration for the evaluer_n_s table
    public function up(): void
    {
        // Create the evaluer_n_s table with the following columns:
        Schema::create('evaluer_n_s', function (Blueprint $table) {
            $table->id(); // Primary key
            // Note
            $table->decimal('max_note', 10, 2);
            $table->decimal('note', 10, 2);
            $table->decimal('coef', 10, 2);
            // Commentaire du prof sur l'apprenant
            $table->text('commentaire')->nullable();
            // Foreign keys
            $table->foreignId('apprenant_id')->constrained('apprenants', 'id_appr');
            $table->foreignId('notion_id')->constrained('notions', 'id_notion');
            $table->foreignId('seance_id')->constrained('seances', 'id_seance');
            // Timestamps
            $table->timestamps();
        });
    }
    // Reverse the migrations
    public function down(): void
    {
        Schema::dropIfExists('evaluer_n_s');
    }
};
