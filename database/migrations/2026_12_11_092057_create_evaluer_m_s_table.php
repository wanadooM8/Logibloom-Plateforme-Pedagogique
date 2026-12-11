<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluer_m_s', function (Blueprint $table) {
            $table->id();
            $table->decimal('max_note', 10, 2);
            $table->decimal('note', 10, 2);
            $table->decimal('coef', 10, 2);
            $table->text('commentaire')->nullable();
            $table->foreignId('apprenant_id')->constrained('apprenants', 'id_appr');
            $table->foreignId('metrique_id')->constrained('metriques', 'id_metrique');
            $table->foreignId('seance_id')->constrained('seances', 'id_seance');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluer_m_s');
    }
};
