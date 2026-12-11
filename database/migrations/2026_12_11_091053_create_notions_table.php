<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notions', function (Blueprint $table) {
            $table->id('id_notion');
            $table->string('nom');
            $table->text('description');
            $table->decimal('coef_progression', 10, 2);
            $table->text('commentaire')->nullable();
            $table->foreignId('matiere_id')->constrained('matieres', 'id_matiere');
            $table->foreignId('notion_id')->nullable()->constrained('notions', 'id_notion');
            $table->timestamps();
            $table->timestamp('ended_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notions');
    }
};
