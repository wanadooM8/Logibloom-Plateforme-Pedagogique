<?php

use Database\Migrations\Concerns\AssociationMigration;

require_once __DIR__.'/Concerns/AssociationMigration.php';

return new class extends AssociationMigration
{
    protected string $tableName = 'contenir';

    protected array $foreignKeys = [
        'id_parcours' => ['parcours', 'id_parcours'],
        'id_matiere' => ['matieres', 'id_matiere'],
    ];
};
