<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Une notion est enregistrée dans EVALUERN dès la planification de la séance :
 * sa note reste vide tant que la séance n'a pas été évaluée.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluer_n', function (Blueprint $table) {
            $table->decimal('note', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('evaluer_n', function (Blueprint $table) {
            $table->decimal('note', 5, 2)->nullable(false)->change();
        });
    }
};
