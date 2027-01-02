<?php

use Database\Migrations\Concerns\AssociationMigration;

require_once __DIR__.'/Concerns/AssociationMigration.php';

return new class extends AssociationMigration
{
    protected string $tableName = 'concerner';

    protected array $foreignKeys = [
        'id_appr' => ['apprenants', 'id_appr'],
        'id_graphique' => ['graphiques', 'id_graphique'],
    ];
};
