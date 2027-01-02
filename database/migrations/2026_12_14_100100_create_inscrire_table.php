<?php

use Database\Migrations\Concerns\AssociationMigration;
use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/Concerns/AssociationMigration.php';

return new class extends AssociationMigration
{
    protected string $tableName = 'inscrire';

    protected array $foreignKeys = [
        'id_appr' => ['apprenants', 'id_appr'],
        'id_matiere' => ['matieres', 'id_matiere'],
    ];

    protected function columns(Blueprint $table): void
    {
        $table->date('date_debut');
        $table->unsignedTinyInteger('etat')->default(1)->comment('1 : en attente, 2 : en cours, 3 : terminé');
        $table->unsignedTinyInteger('estimation_duree')->comment('Durée estimée en mois');
        $table->timestamp('ended_at')->nullable();
    }
};
