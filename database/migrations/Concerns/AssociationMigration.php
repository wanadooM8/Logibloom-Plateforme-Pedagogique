<?php

namespace Database\Migrations\Concerns;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table d'association (CONTENIR, INSCRIRE, PARTICIPER, CONCERNER, EVALUERN, EVALUERM) :
 * sa clé primaire est composée de ses clés étrangères, supprimées en cascade avec leur ligne parente.
 */
abstract class AssociationMigration extends Migration
{
    protected string $tableName;

    /**
     * Clés étrangères, dans l'ordre de la clé primaire composée.
     *
     * @var array<string, array{0: string, 1: string}> colonne => [table référencée, clé référencée]
     */
    protected array $foreignKeys;

    /**
     * Colonnes propres à l'association (note, état…), ajoutées après les clés étrangères.
     */
    protected function columns(Blueprint $table): void
    {
        //
    }

    public function up(): void
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            foreach ($this->foreignKeys as $column => [$referencedTable, $referencedKey]) {
                $table->foreignId($column)->constrained($referencedTable, $referencedKey)->cascadeOnDelete();
            }

            $this->columns($table);
            $table->timestamps();

            $table->primary(array_keys($this->foreignKeys));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists($this->tableName);
    }
}
