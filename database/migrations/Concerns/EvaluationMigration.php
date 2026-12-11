<?php

namespace Database\Migrations\Concerns;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

abstract class EvaluationMigration extends Migration
{
    protected string $tableName;

    protected string $evaluatedForeignKey;

    protected string $evaluatedTable;

    protected string $evaluatedPrimaryKey;

    public function up(): void
    {
        $tableName = $this->tableName;
        $evaluatedForeignKey = $this->evaluatedForeignKey;
        $evaluatedTable = $this->evaluatedTable;
        $evaluatedPrimaryKey = $this->evaluatedPrimaryKey;

        Schema::create($tableName, function (Blueprint $table) use (
            $evaluatedForeignKey,
            $evaluatedTable,
            $evaluatedPrimaryKey
        ) {
            $table->id();
            $table->decimal('max_note', 10, 2);
            $table->decimal('note', 10, 2);
            $table->decimal('coef', 10, 2);
            $table->text('commentaire')->nullable();
            $table->foreignId('apprenant_id')->constrained('apprenants', 'id_appr');
            $table->foreignId($evaluatedForeignKey)->constrained($evaluatedTable, $evaluatedPrimaryKey);
            $table->foreignId('seance_id')->constrained('seances', 'id_seance');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists($this->tableName);
    }
}
