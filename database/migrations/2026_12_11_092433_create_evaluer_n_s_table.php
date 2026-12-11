<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluer_n_s', function (Blueprint $table) {
            $table->id();
            $table->decimal('max_note', 10, 2);
            $table->decimal('note', 10, 2);
            $table->decimal('coef', 10, 2);
            $table->text('commentaire')->nullable();
            $table->foreignId('apprenant_id')->constrained('apprenants', 'id_appr');
            $table->foreignId('notion_id')->constrained('notions', 'id_notion');
            $table->foreignId('seance_id')->constrained('seances', 'id_seance');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluer_n_s');
    }
};
