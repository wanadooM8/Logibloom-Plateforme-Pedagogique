<?php

namespace Database\Migrations\Concerns;

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/AssociationMigration.php';

/**
 * EVALUERN et EVALUERM : une seule note par (apprenant, séance, notion ou métrique).
 * La clé primaire commence par l'apprenant, qui filtre la plupart des requêtes.
 */
abstract class EvaluationMigration extends AssociationMigration
{
    /**
     * Clé étrangère de l'élément évalué (`id_notion` ou `id_metrique`).
     */
    protected string $evaluatedKey;

    /**
     * Table de l'élément évalué (`notions` ou `metriques`).
     */
    protected string $evaluatedTable;

    /**
     * Une note vide est permise pour les métriques : blocage sans réorientation.
     */
    protected bool $noteIsNullable = false;

    public function up(): void
    {
        $this->foreignKeys = [
            'id_appr' => ['apprenants', 'id_appr'],
            'id_seance' => ['seances', 'id_seance'],
            $this->evaluatedKey => [$this->evaluatedTable, $this->evaluatedKey],
        ];

        parent::up();
    }

    protected function columns(Blueprint $table): void
    {
        $table->decimal('max_note', 5, 2)->default(20);
        $table->decimal('note', 5, 2)->nullable($this->noteIsNullable);
        $table->unsignedTinyInteger('coef')->default(1)->comment('De 1 à 10');
        $table->string('commentaire', 150)->nullable();
    }
}
